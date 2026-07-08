<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

$page_title = "Exam Results";

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

$sql = "

SELECT

    results.*,

    students.first_name,

    students.last_name,

    students.admission_no,

    exams.title

FROM results

INNER JOIN exam_attempts
ON results.attempt_id = exam_attempts.id

INNER JOIN students
ON exam_attempts.student_id = students.id

INNER JOIN exams
ON exam_attempts.exam_id = exams.id

ORDER BY results.id DESC

";

$result = $conn->query($sql);

?>

<div class="container-fluid">

<div class="page-header">

<div>

<h2>
<i class="fas fa-chart-line"></i>
Exam Results
</h2>

<p class="text-muted">
View and analyze student exam performance
</p>

</div>

</div>

<div class="card shadow">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>#</th>
<th>Student</th>
<th>Admission</th>
<th>Exam</th>
<th>Score</th>
<th>Percentage</th>
<th>Grade</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$count = 1;

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

?>

<tr>

<td><?= $count++; ?></td>

<td><?= $row['first_name'] . " " . $row['last_name']; ?></td>

<td><?= $row['admission_no']; ?></td>

<td><?= $row['title']; ?></td>

<td><?= $row['score']; ?></td>

<td><?= $row['percentage']; ?>%</td>

<td><?= $row['grade']; ?></td>

<td>

<?php if ($row['grade'] == "A" || $row['grade'] == "B") { ?>

<span class="badge bg-success">Pass</span>

<?php } else { ?>

<span class="badge bg-danger">Fail</span>

<?php } ?>

</td>

</tr>

<?php

    }

} else {

?>

<tr>

<td colspan="8" class="text-center">
No Results Available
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

</div>

<?php

include "../includes/footer.php";

?>