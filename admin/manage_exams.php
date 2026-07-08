<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

$page_title = "Manage Exams";

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
*/

$totalExams = $conn->query("
SELECT COUNT(*) total
FROM exams
")->fetch_assoc()['total'];

$publishedExams = $conn->query("
SELECT COUNT(*) total
FROM exams
WHERE status='Published'
")->fetch_assoc()['total'];

$draftExams = $conn->query("
SELECT COUNT(*) total
FROM exams
WHERE status='Draft'
")->fetch_assoc()['total'];

$closedExams = $conn->query("
SELECT COUNT(*) total
FROM exams
WHERE status='Closed'
")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| GET ALL EXAMS
|--------------------------------------------------------------------------
*/

$sql="

SELECT

exams.*,

categories.category_name,

users.email,

(

SELECT COUNT(*)

FROM exam_attempts

WHERE exam_attempts.exam_id = exams.id

) total_attempts

FROM exams

LEFT JOIN categories

ON exams.category_id = categories.id

LEFT JOIN users

ON exams.created_by = users.id

ORDER BY exams.created_at DESC

";

$result=$conn->query($sql);

?>


<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2>Manage Exams</h2>

<p class="text-muted">

Create, publish and manage examinations

</p>

</div>

<a href="add_exam.php" class="btn btn-primary">

<i class="fas fa-plus"></i>

Create Exam

</a>

</div>

<?php

if(isset($_GET['success'])){

switch($_GET['success']){

case "created":

echo '<div class="alert alert-success">
Exam created successfully.
</div>';
break;

case "published":

echo '<div class="alert alert-success">
Exam published successfully.
</div>';
break;

case "draft":

echo '<div class="alert alert-warning">
Exam moved to Draft.
</div>';
break;

case "closed":

echo '<div class="alert alert-dark">
Exam closed successfully.
</div>';
break;

case "deleted":

echo '<div class="alert alert-danger">
Exam deleted successfully.
</div>';
break;

}

}

?>

<div class="row mb-4">

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h6>Total Exams</h6>

<h2><?= $totalExams; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h6>Published</h6>

<h2 class="text-success">

<?= $publishedExams; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h6>Draft</h6>

<h2 class="text-warning">

<?= $draftExams; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h6>Closed</h6>

<h2 class="text-danger">

<?= $closedExams; ?>

</h2>

</div>

</div>

</div>

</div>


<div class="card shadow">

<div class="card-body">

<div class="table-responsive">

<table

class="table table-bordered table-hover"

id="examTable">

<thead class="table-dark">

<tr>

<th>#</th>

<th>Code</th>

<th>Title</th>

<th>Category</th>

<th>Questions</th>

<th>Duration</th>

<th>Marks</th>

<th>Status</th>

<th>Attempts</th>

<th>Created By</th>

<th>Actions</th>

</tr>

</thead>

<tbody>


<?php

$count = 1;

while($exam = $result->fetch_assoc()){

?>

<tr>

<td><?= $count++; ?></td>

<td>

<strong>

<?= htmlspecialchars($exam['exam_code']); ?>

</strong>

</td>

<td>

<?= htmlspecialchars($exam['title']); ?>

</td>

<td>

<?= htmlspecialchars($exam['category_name']); ?>

</td>

<td>

<?= $exam['total_questions']; ?>

</td>

<td>

<?= $exam['duration']; ?> mins

</td>

<td>

<?= $exam['total_marks']; ?>

</td>

<td>

<?php

switch($exam['status']){

case "Published":

echo '<span class="badge bg-success">Published</span>';

break;

case "Draft":

echo '<span class="badge bg-warning text-dark">Draft</span>';

break;

case "Closed":

echo '<span class="badge bg-danger">Closed</span>';

break;

default:

echo '<span class="badge bg-secondary">'.$exam['status'].'</span>';

}

?>

</td>

<td>

<span class="badge bg-info">

<?= $exam['total_attempts']; ?>

</span>

</td>

<td>

<?= htmlspecialchars($exam['email']); ?>

</td>

<td width="260">

<a

href="edit_exam.php?id=<?= $exam['id']; ?>"

class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a

href="publish_exam.php?id=<?= $exam['id']; ?>"

class="btn btn-success btn-sm"

onclick="return confirm('Publish this exam?')">

<i class="fas fa-upload"></i>

</a>

<a

href="draft_exam.php?id=<?= $exam['id']; ?>"

class="btn btn-secondary btn-sm"

onclick="return confirm('Move exam to Draft?')">

<i class="fas fa-file"></i>

</a>

<a

href="close_exam.php?id=<?= $exam['id']; ?>"

class="btn btn-dark btn-sm"

onclick="return confirm('Close this exam?')">

<i class="fas fa-lock"></i>

</a>

<a

href="delete_exam.php?id=<?= $exam['id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete this exam permanently?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

<script>

$(document).ready(function(){

$('#examTable').DataTable({

pageLength:10,

responsive:true,

ordering:true,

language:{

search:"Search Exams:",

lengthMenu:"Show _MENU_ Exams",

zeroRecords:"No Exams Found"

}

});

});

</script>

<?php

include "../includes/footer.php";

?>


