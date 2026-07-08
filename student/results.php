<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";

$page_title = "Exam Result";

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

$stmt = $conn->prepare("

SELECT id

FROM students

WHERE user_id=?

LIMIT 1

");

$stmt->bind_param("i",$user_id);

$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

if(!$student){

    die("Student not found.");

}

$student_id = $student['id'];

/*
|--------------------------------------------------------------------------
| LOAD RESULT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("

SELECT

r.*,

e.title,

e.total_marks,

e.pass_mark,

ea.submitted_at,

ea.student_id

FROM results r

INNER JOIN exam_attempts ea

ON r.attempt_id = ea.id

INNER JOIN exams e

ON ea.exam_id = e.id

WHERE r.attempt_id=?

AND ea.student_id=?

LIMIT 1

");

$stmt->bind_param(

"ii",

$attempt_id,

$student_id

);

$stmt->execute();

$result = $stmt->get_result()->fetch_assoc();

if(!$result){

    die("Result not found.");

}

include "../includes/student_header.php";
include "../includes/student_navbar.php";
include "../includes/student_sidebar.php";

?>

<div class="main-content">

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>

<?= htmlspecialchars($result['title']); ?>

</h3>

</div>

<div class="card-body">

<div class="row text-center">

<div class="col-md-3">

<h6>Score</h6>

<h2 class="text-primary">

<?= $result['score']; ?>

/

<?= $result['total_marks']; ?>

</h2>

</div>

<div class="col-md-3">

<h6>Percentage</h6>

<h2 class="text-info">

<?= number_format($result['percentage'],2); ?>%

</h2>

</div>

<div class="col-md-3">

<h6>Grade</h6>

<h2 class="text-success">

<?= $result['grade']; ?>

</h2>

</div>

<div class="col-md-3">

<h6>Status</h6>

<?php if($result['remark']=="Passed"){ ?>

<span class="badge bg-success fs-5">

PASSED

</span>

<?php }else{ ?>

<span class="badge bg-danger fs-5">

FAILED

</span>

<?php } ?>

</div>

</div>

<hr>

<div class="row text-center">

<div class="col-md-4">

<div class="card border-success">

<div class="card-body">

<h6>

Correct Answers

</h6>

<h2 class="text-success">

<?= $result['correct_answers']; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-danger">

<div class="card-body">

<h6>

Wrong Answers

</h6>

<h2 class="text-danger">

<?= $result['wrong_answers']; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-warning">

<div class="card-body">

<h6>

Unanswered

</h6>

<h2 class="text-warning">

<?= $result['unanswered']; ?>

</h2>

</div>

</div>

</div>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<strong>Total Questions:</strong>

<?= $result['total_questions']; ?>

</div>

<div class="col-md-6">

<strong>Submitted At:</strong>

<?= $result['submitted_at']; ?>

</div>

</div>

<hr>

<div class="text-center">

<h4>

<?= htmlspecialchars($result['remark']); ?>

</h4>

<br>

<a

href="available_exams.php"

class="btn btn-primary">

<i class="fas fa-file-alt"></i>

Available Exams

</a>

<a

href="dashboard.php"

class="btn btn-secondary">

<i class="fas fa-home"></i>

Dashboard

</a>

</div>

</div>

</div>

</div>

</div>

<?php include "../includes/student_footer.php"; ?>

