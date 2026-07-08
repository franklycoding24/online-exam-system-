<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";

if($_SERVER['REQUEST_METHOD']!="POST"){

    header("Location: available_exams.php");
    exit();

}

$attempt_id = intval($_POST['attempt_id']);

$answers = $_POST['answer'] ?? [];

/*
|--------------------------------------------------------------------------
| GET ATTEMPT
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

SELECT *

FROM exam_attempts

WHERE id=?

LIMIT 1

");

$stmt->bind_param("i",$attempt_id);

$stmt->execute();

$attempt=$stmt->get_result()->fetch_assoc();

if(!$attempt){

    die("Invalid attempt.");

}

if($attempt['status']=="Submitted"){

    header("Location: results.php?attempt=".$attempt_id);
    exit();

}

$exam_id=$attempt['exam_id'];


/*
|--------------------------------------------------------------------------
| LOAD QUESTIONS
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

SELECT

question_id AS id,

marks

FROM exam_attempt_questions

WHERE attempt_id=?

ORDER BY question_order

");

$stmt->bind_param("i",$attempt_id);

$stmt->execute();

$questions=$stmt->get_result();

/*
|--------------------------------------------------------------------------
| INITIALIZE
|--------------------------------------------------------------------------
*/

$total_questions=0;

$correct_answers=0;

$wrong_answers=0;

$unanswered=0;

$total_score=0;


/*
|--------------------------------------------------------------------------
| MARK QUESTIONS
|--------------------------------------------------------------------------
*/

$stmtAnswer=$conn->prepare("

INSERT INTO student_answers

(attempt_id,question_id,selected_option_id,is_correct,marks_awarded)

VALUES (?,?,?,?,?)

");

while($question=$questions->fetch_assoc()){

    $total_questions++;

    $qid=$question['id'];

    $marks=$question['marks'];

    $selected=null;
    $is_correct=0;
    $awarded=0.00;

    if(isset($answers[$qid]) && $answers[$qid]!==""){

        $selected=intval($answers[$qid]);

        /*
        The selected_option_id must belong to THIS question, otherwise a
        student could submit an option id borrowed from another question
        to fake a correct answer.
        */

        $stmt2=$conn->prepare("

        SELECT is_correct

        FROM question_options

        WHERE id=?

        AND question_id=?

        LIMIT 1

        ");

        $stmt2->bind_param("ii",$selected,$qid);

        $stmt2->execute();

        $option=$stmt2->get_result()->fetch_assoc();

        if($option && $option['is_correct']==1){

            $correct_answers++;

            $total_score += $marks;

            $is_correct=1;

            $awarded=$marks;

        }else{

            $wrong_answers++;

        }

    }else{

        $unanswered++;

        $selected=null;

    }

    $stmtAnswer->bind_param(

    "iiiid",

    $attempt_id,
    $qid,
    $selected,
    $is_correct,
    $awarded

    );

    $stmtAnswer->execute();

}


/*
|--------------------------------------------------------------------------
| CALCULATE RESULT
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

SELECT total_marks,pass_mark

FROM exams

WHERE id=?

");

$stmt->bind_param("i",$exam_id);

$stmt->execute();

$exam=$stmt->get_result()->fetch_assoc();

$total_marks=$exam['total_marks'];

$pass_mark=$exam['pass_mark'];

$percentage=0;

if($total_marks>0){

    $percentage=($total_score/$total_marks)*100;

}

if($percentage>=70){

    $grade="A";

}elseif($percentage>=60){

    $grade="B";

}elseif($percentage>=50){

    $grade="C";

}elseif($percentage>=40){

    $grade="D";

}else{

    $grade="E";

}

$remark=($percentage>=$pass_mark)
? "Passed"
: "Failed";


/*
|--------------------------------------------------------------------------
| SAVE RESULT
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

INSERT INTO results(

attempt_id,
total_questions,
correct_answers,
wrong_answers,
unanswered,
score,
percentage,
grade,
remark

)

VALUES

(?,?,?,?,?,?,?,?,?)

");

$stmt->bind_param(

"iiiiiddss",

$attempt_id,
$total_questions,
$correct_answers,
$wrong_answers,
$unanswered,
$total_score,
$percentage,
$grade,
$remark

);

$stmt->execute();

/*
|--------------------------------------------------------------------------
| UPDATE ATTEMPT
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

UPDATE exam_attempts

SET

submitted_at=NOW(),

status='Submitted',

score=?,

percentage=?

WHERE id=?

");

$stmt->bind_param(

"ddi",

$total_score,

$percentage,

$attempt_id

);

$stmt->execute();

/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

header("Location: results.php?attempt=".$attempt_id);

exit();

?>