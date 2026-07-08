<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";

$page_title = "Available Exams";

/*
|--------------------------------------------------------------------------
| GET LOGGED IN STUDENT
|--------------------------------------------------------------------------
*/

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT id, first_name, last_name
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
| GET AVAILABLE EXAMS
|--------------------------------------------------------------------------
*/

$sql = "

SELECT

e.*,

c.category_name,

(

SELECT status

FROM exam_attempts

WHERE exam_id=e.id

AND student_id=?

LIMIT 1

) attempt_status,

(

SELECT id

FROM exam_attempts

WHERE exam_id=e.id

AND student_id=?

LIMIT 1

) attempt_id

FROM exams e

LEFT JOIN categories c

ON e.category_id=c.id

WHERE e.status='Published'

ORDER BY e.created_at DESC

";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii",$student_id,$student_id);
$stmt->execute();

$exams = $stmt->get_result();

include "../includes/student_header.php";
include "../includes/student_navbar.php";
include "../includes/student_sidebar.php";

?>

<div class="main-content">

<div class="container-fluid">

<div class="d-flex justify-content-between mb-4">

<div>

<h2>Available Exams</h2>

<p class="text-muted">

Select an examination to begin.

</p>

</div>

</div>

<div class="row">

<?php

if($exams->num_rows > 0){

while($exam = $exams->fetch_assoc()){

?>

<div class="col-lg-4 mb-4">

<div class="card shadow h-100 border-0">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

<?= htmlspecialchars($exam['title']); ?>

</h5>

</div>

<div class="card-body">

<p>

<strong>Exam Code:</strong>

<?= htmlspecialchars($exam['exam_code']); ?>

</p>

<p>

<strong>Category:</strong>

<?= htmlspecialchars($exam['category_name']); ?>

</p>

<p>

<strong>Duration:</strong>

<?= $exam['duration']; ?> Minutes

</p>

<p>

<strong>Questions:</strong>

<?= $exam['total_questions']; ?>

</p>

<p>

<strong>Total Marks:</strong>

<?= $exam['total_marks']; ?>

</p>

<p>

<strong>Pass Mark:</strong>

<?= $exam['pass_mark']; ?>

</p>

<hr>

<?php

switch($exam['attempt_status']){

case "Submitted":

?>

<span class="badge bg-success">

Completed

</span>

<?php

break;

case "In Progress":

?>

<span class="badge bg-warning text-dark">

In Progress

</span>

<?php

break;

case "Timed Out":

?>

<span class="badge bg-danger">

Timed Out

</span>

<?php

break;

default:

?>

<span class="badge bg-info">

Not Started

</span>

<?php

}

?>

</div>

<div class="card-footer text-center">

<?php

if($exam['attempt_status']=="Submitted"){

?>

<a

href="results.php?attempt=<?= $exam['attempt_id']; ?>"

class="btn btn-success w-100">

<i class="fas fa-chart-line"></i>

View Result

</a>

<?php

}elseif($exam['attempt_status']=="In Progress"){

?>

<a

href="take_exam.php?attempt=<?= $exam['attempt_id']; ?>"

class="btn btn-warning w-100">

<i class="fas fa-play"></i>

Continue Exam

</a>

<?php

}else{

?>

<a

href="instructions.php?id=<?= $exam['id']; ?>"

class="btn btn-primary w-100">

<i class="fas fa-file-alt"></i>

Start Exam

</a>

<?php

}

?>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-info text-center">

<h4>

No Published Exams Available

</h4>

<p>

Please check back later.

</p>

</div>

</div>

<?php

}

?>

</div>

</div>

</div>

<?php

include "../includes/student_footer.php";

?>
