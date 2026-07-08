<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";

$page_title = "Exam Instructions";

if(!isset($_GET['id'])){
    header("Location: available_exams.php");
    exit();
}

$exam_id = intval($_GET['id']);

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET STUDENT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT id,first_name,last_name
FROM students
WHERE user_id=?
LIMIT 1
");

$stmt->bind_param("i",$user_id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

if(!$student){
    die("Student profile not found.");
}

$student_id = $student['id'];

/*
|--------------------------------------------------------------------------
| GET EXAM
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT
exams.*,
categories.category_name
FROM exams
LEFT JOIN categories
ON exams.category_id=categories.id
WHERE exams.id=?
AND exams.status='Published'
LIMIT 1
");

$stmt->bind_param("i",$exam_id);
$stmt->execute();

$exam = $stmt->get_result()->fetch_assoc();

if(!$exam){
    die("Exam not found.");
}

/*
|--------------------------------------------------------------------------
| CHECK IF ALREADY SUBMITTED
|--------------------------------------------------------------------------
*/

$stmt=$conn->prepare("
SELECT id
FROM exam_attempts
WHERE exam_id=?
AND student_id=?
AND status='Submitted'
LIMIT 1
");

$stmt->bind_param("ii",$exam_id,$student_id);
$stmt->execute();

if($stmt->get_result()->num_rows>0){

header("Location: available_exams.php");
exit();

}

/*
|--------------------------------------------------------------------------
| START EXAM
|--------------------------------------------------------------------------
*/

if(isset($_POST['start_exam'])){

    /*
    CHECK EXISTING ATTEMPT
    */

    $stmt=$conn->prepare("
    SELECT id
    FROM exam_attempts
    WHERE exam_id=?
    AND student_id=?
    AND status='In Progress'
    LIMIT 1
    ");

    $stmt->bind_param("ii",$exam_id,$student_id);
    $stmt->execute();

    $attempt=$stmt->get_result()->fetch_assoc();

    if($attempt){

        $attempt_id=$attempt['id'];

    }else{

        $stmt=$conn->prepare("
        INSERT INTO exam_attempts
        (
        exam_id,
        student_id,
        started_at,
        status
        )
        VALUES
        (
        ?,
        ?,
        NOW(),
        'In Progress'
        )
        ");

        $stmt->bind_param("ii",$exam_id,$student_id);
        $stmt->execute();

        $attempt_id=$conn->insert_id;

        /*
        |--------------------------------------------------------------------------
        | LOCK IN THE QUESTIONS FOR THIS ATTEMPT
        |--------------------------------------------------------------------------
        | Picked once, right here, and saved to exam_attempt_questions so that
        | the exact same questions the student sees on take_exam.php are the
        | ones submit_exam.php marks against. This is what actually makes the
        | scoring correct.
        */

        $stmt=$conn->prepare("
        SELECT id,marks
        FROM questions
        WHERE category_id=?
        ORDER BY RAND()
        LIMIT ?
        ");

        $stmt->bind_param("ii",$exam['category_id'],$exam['total_questions']);
        $stmt->execute();

        $picked=$stmt->get_result();

        $insertQ=$conn->prepare("
        INSERT INTO exam_attempt_questions
        (attempt_id,question_id,question_order,marks)
        VALUES (?,?,?,?)
        ");

        $order=1;

        while($pq=$picked->fetch_assoc()){

            $pqid=$pq['id'];
            $pqmarks=$pq['marks'];

            $insertQ->bind_param("iiii",$attempt_id,$pqid,$order,$pqmarks);
            $insertQ->execute();

            $order++;
        }
    }

    header("Location: take_exam.php?attempt=".$attempt_id);
    exit();

}

include "../includes/student_header.php";
include "../includes/student_navbar.php";
include "../includes/student_sidebar.php";

?>

<div class="main-content">

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3><?= htmlspecialchars($exam['title']); ?></h3>

</div>

<div class="card-body">

<p><?= nl2br(htmlspecialchars($exam['description'])); ?></p>

<hr>

<div class="row">

<div class="col-md-3">
<strong>Category</strong><br>
<?= htmlspecialchars($exam['category_name']); ?>
</div>

<div class="col-md-3">
<strong>Duration</strong><br>
<?= $exam['duration']; ?> Minutes
</div>

<div class="col-md-3">
<strong>Total Questions</strong><br>
<?= $exam['total_questions']; ?>
</div>

<div class="col-md-3">
<strong>Total Marks</strong><br>
<?= $exam['total_marks']; ?>
</div>

</div>

<hr>

<h5>Instructions</h5>

<ul>

<li>Read every question carefully.</li>

<li>You cannot refresh the page during the exam.</li>

<li>The timer starts immediately.</li>

<li>The exam will auto-submit when time expires.</li>

<li>Your result is calculated immediately after submission.</li>

</ul>

<form method="POST">

<button
type="submit"
name="start_exam"
class="btn btn-success">

<i class="fas fa-play"></i>

Start Exam

</button>

<a
href="available_exams.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php include "../includes/student_footer.php"; ?>