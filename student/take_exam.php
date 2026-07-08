<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";

$page_title="Take Exam";

if(!isset($_GET['attempt'])){

    header("Location: available_exams.php");
    exit();

}

$attempt_id = intval($_GET['attempt']);

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET STUDENT
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

SELECT id

FROM students

WHERE user_id=?

LIMIT 1

");

$stmt->bind_param("i",$user_id);
$stmt->execute();

$student=$stmt->get_result()->fetch_assoc();

if(!$student){

    die("Student not found");

}

$student_id=$student['id'];

/*
|--------------------------------------------------------------------------
| GET ATTEMPT
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

SELECT

ea.*,

e.title,

e.duration,

e.total_questions,

e.total_marks,

e.category_id

FROM exam_attempts ea

INNER JOIN exams e

ON ea.exam_id=e.id

WHERE ea.id=?

AND ea.student_id=?

LIMIT 1

");

$stmt->bind_param(

"ii",

$attempt_id,

$student_id

);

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
| LOAD RANDOM QUESTIONS
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("

SELECT

q.id,

q.question,

eaq.marks

FROM exam_attempt_questions eaq

INNER JOIN questions q

ON eaq.question_id=q.id

WHERE eaq.attempt_id=?

ORDER BY eaq.question_order

");

$stmt->bind_param(

"i",

$attempt_id

);

$stmt->execute();

$questions=$stmt->get_result();

if($questions->num_rows==0){

    die("No questions found for this attempt.");

}

include "../includes/student_header.php";
include "../includes/student_navbar.php";
include "../includes/student_sidebar.php";

?>


<div class="main-content">

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2>

<?= htmlspecialchars($attempt['title']); ?>

</h2>

<p class="text-muted">

Answer all questions before submitting.

</p>

</div>

<div class="alert alert-danger">

<strong>

Time Left:

<span id="timer">

<?= $attempt['duration']; ?>:00

</span>

</strong>

</div>

</div>

<form

method="POST"

action="submit_exam.php"

id="examForm">

<input

type="hidden"

name="attempt_id"

value="<?= $attempt_id; ?>">

<?php

$number = 1;

while($question = $questions->fetch_assoc()){

?>

<div class="card shadow mb-4">

<div class="card-header bg-primary text-white">

Question <?= $number; ?>

<span class="float-end">

<?= $question['marks']; ?> Marks

</span>

</div>

<div class="card-body">

<h5>

<?= htmlspecialchars($question['question']); ?>

</h5>

<hr>

<?php

$qid = $question['id'];

$stmt2 = $conn->prepare("

SELECT *

FROM question_options

WHERE question_id=?

ORDER BY option_label

");

$stmt2->bind_param("i",$qid);

$stmt2->execute();

$options = $stmt2->get_result();

while($option = $options->fetch_assoc()){

?>

<div class="form-check mb-2">

<input

class="form-check-input"

type="radio"

name="answer[<?= $qid; ?>]"

value="<?= $option['id']; ?>"

id="option<?= $option['id']; ?>">

<label

class="form-check-label"

for="option<?= $option['id']; ?>">

<strong>

<?= $option['option_label']; ?>.

</strong>

<?= htmlspecialchars($option['option_text']); ?>

</label>

</div>

<?php

}

?>

</div>

</div>

<?php

$number++;

}

?>

<div class="text-center mb-5">

<button

type="submit"

class="btn btn-success btn-lg"

onclick="return confirm('Submit your exam?')">

<i class="fas fa-paper-plane"></i>

Submit Exam

</button>

</div>

</form>

</div>

</div>

<script>

let seconds = <?= $attempt['duration']; ?> * 60;

const timer = document.getElementById("timer");

const countdown = setInterval(function(){

let mins = Math.floor(seconds / 60);

let secs = seconds % 60;

timer.innerHTML =

mins + ":" +

(secs < 10 ? "0" : "") +

secs;

seconds--;

if(seconds < 0){

clearInterval(countdown);

alert("Time is up. Your exam will now be submitted.");

document.getElementById("examForm").submit();

}

},1000);

</script>

<?php

include "../includes/student_footer.php";

?>