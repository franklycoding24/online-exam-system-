<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

if(!isset($_GET['id'])){

    header("Location: manage_exams.php");
    exit();

}

$id = intval($_GET['id']);

$error = "";
$success = "";

/*
|--------------------------------------------------------------------------
| LOAD EXAM
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("

SELECT *

FROM exams

WHERE id=?

LIMIT 1

");

$stmt->bind_param("i",$id);

$stmt->execute();

$exam = $stmt->get_result()->fetch_assoc();

if(!$exam){

    die("Exam not found.");

}

/*
|--------------------------------------------------------------------------
| UPDATE EXAM
|--------------------------------------------------------------------------
*/

if(isset($_POST['update'])){

    $exam_code = trim($_POST['exam_code']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $duration = intval($_POST['duration']);
    $total_marks = intval($_POST['total_marks']);
    $pass_mark = intval($_POST['pass_mark']);
    $total_questions = intval($_POST['total_questions']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("

    UPDATE exams

    SET

    exam_code=?,
    title=?,
    description=?,
    category_id=?,
    duration=?,
    total_marks=?,
    pass_mark=?,
    total_questions=?,
    status=?

    WHERE id=?

    ");

    $stmt->bind_param(

    "sssiiiiisi",

    $exam_code,
    $title,
    $description,
    $category_id,
    $duration,
    $total_marks,
    $pass_mark,
    $total_questions,
    $status,
    $id

    );

    if($stmt->execute()){

        header("Location: manage_exams.php?success=updated");
        exit();

    }else{

        $error = $stmt->error;

    }

}

/*
|--------------------------------------------------------------------------
| PAGE
|--------------------------------------------------------------------------
*/

$page_title="Edit Exam";

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

?>



<div class="container-fluid">

<div class="row">

<div class="col-lg-10 mx-auto">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h4 class="mb-0">

<i class="fas fa-edit"></i>

Edit Exam

</h4>

</div>

<div class="card-body">

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-4 mb-3">

<label class="form-label">

Exam Code

</label>

<input
type="text"
name="exam_code"
class="form-control"
value="<?= htmlspecialchars($exam['exam_code']); ?>"
required>

</div>

<div class="col-md-8 mb-3">

<label class="form-label">

Exam Title

</label>

<input
type="text"
name="title"
class="form-control"
value="<?= htmlspecialchars($exam['title']); ?>"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="description"
class="form-control"
rows="4"><?= htmlspecialchars($exam['description']); ?></textarea>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Category

</label>

<select
name="category_id"
class="form-select"
required>

<?php

$categories = $conn->query("

SELECT *

FROM categories

ORDER BY category_name

");

while($cat = $categories->fetch_assoc()){

?>

<option
value="<?= $cat['id']; ?>"
<?= ($cat['id']==$exam['category_id']) ? "selected" : ""; ?>>

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Status

</label>

<select
name="status"
class="form-select">

<option
value="Draft"
<?= ($exam['status']=="Draft") ? "selected" : ""; ?>>

Draft

</option>

<option
value="Published"
<?= ($exam['status']=="Published") ? "selected" : ""; ?>>

Published

</option>

<option
value="Closed"
<?= ($exam['status']=="Closed") ? "selected" : ""; ?>>

Closed

</option>

</select>

</div>

</div>

<div class="row">

<div class="col-md-3 mb-3">

<label class="form-label">

Duration

</label>

<input
type="number"
name="duration"
class="form-control"
value="<?= $exam['duration']; ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label">

Questions

</label>

<input
type="number"
name="total_questions"
class="form-control"
value="<?= $exam['total_questions']; ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label">

Total Marks

</label>

<input
type="number"
name="total_marks"
class="form-control"
value="<?= $exam['total_marks']; ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label">

Pass Mark

</label>

<input
type="number"
name="pass_mark"
class="form-control"
value="<?= $exam['pass_mark']; ?>"
required>

</div>

</div>

<hr>

<div class="d-flex justify-content-between">

<a
href="manage_exams.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

<button
type="submit"
name="update"
class="btn btn-success">

<i class="fas fa-save"></i>

Update Exam

</button>

</div>

</form>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>