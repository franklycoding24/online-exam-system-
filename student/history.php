<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";

$page_title = "Exam History";

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET STUDENT ID
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT id
FROM students
WHERE user_id=?
LIMIT 1
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    die("Student not found.");
}

$student_id = $student['id'];

/*
|--------------------------------------------------------------------------
| GET ALL RESULTS FOR THIS STUDENT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT
results.*,
exams.title,
exams.exam_code,
exam_attempts.submitted_at
FROM results
INNER JOIN exam_attempts
ON results.attempt_id = exam_attempts.id
INNER JOIN exams
ON exam_attempts.exam_id = exams.id
WHERE exam_attempts.student_id=?
ORDER BY results.id DESC
");

$stmt->bind_param("i", $student_id);
$stmt->execute();

$results = $stmt->get_result();

include "../includes/student_header.php";
include "../includes/student_navbar.php";
include "../includes/student_sidebar.php";

?>

<div class="main-content">
<div class="container-fluid">

<div class="page-header">
<h2><i class="fas fa-history"></i> Exam History</h2>
<p class="text-muted">View your previous examination performance</p>
</div>

<div class="card shadow">
<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>#</th>
<th>Exam Code</th>
<th>Exam</th>
<th>Score</th>
<th>Percentage</th>
<th>Grade</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
$count = 1;

if ($results->num_rows > 0) {

    while ($row = $results->fetch_assoc()) {
?>

<tr>
<td><?= $count++; ?></td>
<td><?= htmlspecialchars($row['exam_code']); ?></td>
<td><?= htmlspecialchars($row['title']); ?></td>
<td><?= $row['score']; ?></td>
<td><?= round($row['percentage'], 2); ?>%</td>
<td><span class="badge bg-primary"><?= htmlspecialchars($row['grade']); ?></span></td>
<td>
<?php if ($row['remark'] == "Passed") { ?>
<span class="badge bg-success">Passed</span>
<?php } else { ?>
<span class="badge bg-danger">Failed</span>
<?php } ?>
</td>
<td><?= htmlspecialchars($row['submitted_at']); ?></td>
<td>
<a href="results.php?attempt=<?= $row['attempt_id']; ?>" class="btn btn-info btn-sm text-white">
<i class="fas fa-eye"></i> View
</a>
</td>
</tr>

<?php
    }

} else {
?>

<tr>
<td colspan="9" class="text-center">No examination history found</td>
</tr>

<?php
}
?>

</tbody>
</table>
</div>
</div>
</div>

</div>
</div>

<?php
include "../includes/student_footer.php";
?>
