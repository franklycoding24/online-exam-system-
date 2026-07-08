<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

$page_title = "Create Exam";

$error = "";
$success = "";

if(isset($_POST['save'])){

    $exam_code = trim($_POST['exam_code']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $instructions = trim($_POST['instructions']);

    $category_id = intval($_POST['category_id']);
    $duration = intval($_POST['duration']);
    $total_questions = intval($_POST['total_questions']);
    $total_marks = intval($_POST['total_marks']);
    $pass_mark = intval($_POST['pass_mark']);

    $status = $_POST['status'];

    $randomize_questions =
    isset($_POST['randomize_questions']) ? 1 : 0;

    $start_time =
    !empty($_POST['start_time'])
    ? $_POST['start_time']
    : NULL;

    $end_time =
    !empty($_POST['end_time'])
    ? $_POST['end_time']
    : NULL;

    $created_by = $_SESSION['user_id'];

    /*
    ----------------------------------------
    VALIDATION
    ----------------------------------------
    */

    if(
        empty($exam_code) ||
        empty($title) ||
        empty($category_id)
    ){

        $error="Please fill all required fields.";

    }

    elseif($pass_mark > $total_marks){

        $error="Pass mark cannot exceed Total Marks.";

    }

    elseif($total_questions <=0){

        $error="Invalid number of questions.";

    }

    else{

        /*
        CHECK DUPLICATE EXAM CODE
       
        */

        $check=$conn->prepare("
        SELECT id
        FROM exams
        WHERE exam_code=?
        LIMIT 1
        ");

        $check->bind_param(
        "s",
        $exam_code
        );

        $check->execute();

        if($check->get_result()->num_rows>0){

            $error="Exam Code already exists.";

        }

        else{

            /*
            ----------------------------------------
            INSERT EXAM
            ----------------------------------------
            */

            $stmt=$conn->prepare("

            INSERT INTO exams
            (

            exam_code,
            title,
            description,
            instructions,
            category_id,
            duration,
            total_marks,
            pass_mark,
            status,
            start_time,
            end_time,
            created_by,
            total_questions,
            randomize_questions

            )

            VALUES

            (?,?,?,?,?,?,?,?,?,?,?,?,?,?)

            ");

            $stmt->bind_param(

            "ssssiisssssiii",

            $exam_code,
            $title,
            $description,
            $instructions,
            $category_id,
            $duration,
            $total_marks,
            $pass_mark,
            $status,
            $start_time,
            $end_time,
            $created_by,
            $total_questions,
            $randomize_questions

            );

            if($stmt->execute()){

                header("Location: manage_exams.php?success=created");
                exit();

            }else{

                $error=$stmt->error;

            }

        }

    }

}

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
?>


<div class="container-fluid">

<div class="row">

<div class="col-lg-10 mx-auto">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">
<i class="fas fa-file-alt"></i>
Create New Exam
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

<!-- Exam Code -->

<div class="col-md-4 mb-3">

<label class="form-label">

Exam Code

</label>

<input
type="text"
name="exam_code"
class="form-control"
placeholder="e.g CSC101"
required>

</div>

<!-- Title -->

<div class="col-md-8 mb-3">

<label class="form-label">

Exam Title

</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

</div>

<!-- Description -->

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="description"
rows="3"
class="form-control"></textarea>

</div>

<!-- Instructions -->

<div class="mb-3">

<label class="form-label">

Instructions

</label>

<textarea
name="instructions"
rows="4"
class="form-control"
placeholder="Enter exam instructions..."></textarea>

</div>

<div class="row">

<!-- Category -->

<div class="col-md-6 mb-3">

<label class="form-label">

Category

</label>

<select
name="category_id"
class="form-select"
required>

<option value="">

Select Category

</option>

<?php

$cats=$conn->query("
SELECT *
FROM categories
ORDER BY category_name ASC
");

while($cat=$cats->fetch_assoc()){

?>

<option value="<?= $cat['id']; ?>">

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php } ?>

</select>

</div>

<!-- Status -->

<div class="col-md-6 mb-3">

<label class="form-label">

Status

</label>

<select
name="status"
class="form-select">

<option value="Draft">

Draft

</option>

<option value="Published">

Published

</option>

<option value="Closed">

Closed

</option>

</select>

</div>

</div>

<div class="row">

<hr>

<div class="row">

<div class="col-md-3 mb-3">

<label class="form-label">

Duration (Minutes)

</label>

<input
type="number"
name="duration"
class="form-control"
min="1"
required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label">

Total Questions

</label>

<input
type="number"
name="total_questions"
class="form-control"
min="1"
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
min="1"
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
min="1"
required>

</div>

</div>

<!-- Start Time -->

<div class="col-md-6 mb-3">

<label class="form-label">

Start Date & Time

</label>

<input
type="datetime-local"
name="start_time"
class="form-control">

</div>

<!-- End Time -->

<div class="col-md-6 mb-3">

<label class="form-label">

End Date & Time

</label>

<input
type="datetime-local"
name="end_time"
class="form-control">

</div>

</div>

<hr>

<div class="form-check form-switch mb-4">

<input
class="form-check-input"
type="checkbox"
name="randomize_questions"
id="randomize"
checked>

<label
class="form-check-label"
for="randomize">

Randomize Questions for Every Student

</label>

</div>

<hr>

<div class="d-flex justify-content-between">

<a
href="manage_exams.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

<div>

<button
type="reset"
class="btn btn-warning">

<i class="fas fa-undo"></i>

Reset

</button>

<button
type="submit"
name="save"
class="btn btn-success">

<i class="fas fa-save"></i>

Save Exam

</button>

</div>

</div>

</form>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>