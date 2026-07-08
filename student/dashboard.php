<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";


$page_title = "Student Dashboard";



/*
|--------------------------------------------------------------------------
| GET LOGGED IN STUDENT
|--------------------------------------------------------------------------
*/


$user_id = $_SESSION['user_id'];



$sql = "

SELECT

students.*,

users.email,

courses.course_name


FROM students


INNER JOIN users

ON students.user_id = users.id


INNER JOIN courses

ON students.course_id = courses.id


WHERE students.user_id = ?

";



$stmt = $conn->prepare($sql);

$stmt->bind_param("i",$user_id);

$stmt->execute();


$student = $stmt->get_result()->fetch_assoc();



if(!$student){

    die("Student profile not found");

}



$student_id = $student['id'];



/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
*/


/*
AVAILABLE EXAMS
*/

$sql = "

SELECT COUNT(*) AS total

FROM exams

WHERE status='Published'

";



$result = $conn->query($sql);


$available_exams = 0;


if($result){

    $available_exams = $result
    ->fetch_assoc()['total'];

}




/*
COMPLETED EXAMS
*/


$stmt = $conn->prepare("

SELECT COUNT(*) AS total

FROM exam_attempts

WHERE student_id=?

AND status IN ('Submitted','Timed Out')

");



$stmt->bind_param("i",$student_id);

$stmt->execute();



$completed_exams = $stmt
->get_result()
->fetch_assoc()['total'];




/*
PENDING EXAMS
*/


$pending_exams = $available_exams - $completed_exams;


if($pending_exams < 0){

    $pending_exams = 0;

}




/*
AVERAGE SCORE
*/


$stmt = $conn->prepare("

SELECT AVG(results.percentage) AS average_score


FROM results


INNER JOIN exam_attempts


ON results.attempt_id = exam_attempts.id


WHERE exam_attempts.student_id = ?

");



$stmt->bind_param("i",$student_id);


$stmt->execute();



$row = $stmt
->get_result()
->fetch_assoc();



$average_score = round(
$row['average_score'] ?? 0
);





/*
|--------------------------------------------------------------------------
| RECENT RESULTS
|--------------------------------------------------------------------------
*/


$stmt = $conn->prepare("

SELECT

results.*,

exams.title


FROM results


INNER JOIN exam_attempts


ON results.attempt_id = exam_attempts.id



INNER JOIN exams


ON exam_attempts.exam_id = exams.id



WHERE exam_attempts.student_id = ?


ORDER BY results.id DESC


LIMIT 5


");



$stmt->bind_param("i",$student_id);


$stmt->execute();


$recent_results = $stmt->get_result();





/*
|--------------------------------------------------------------------------
| AVAILABLE EXAMS LIST
|--------------------------------------------------------------------------
*/


$exam_list = $conn->query("


SELECT

id,

title,

duration,

total_marks,

pass_mark


FROM exams


WHERE status='Active'


ORDER BY id DESC



");





/*
|--------------------------------------------------------------------------
| PERFORMANCE DATA
|--------------------------------------------------------------------------
*/


$chart_data = [];


$stmt = $conn->prepare("


SELECT

exams.title,

results.percentage


FROM results


INNER JOIN exam_attempts


ON results.attempt_id = exam_attempts.id


INNER JOIN exams


ON exam_attempts.exam_id = exams.id


WHERE exam_attempts.student_id = ?


ORDER BY results.id DESC


LIMIT 5


");



$stmt->bind_param("i",$student_id);


$stmt->execute();



$chart_result = $stmt->get_result();



while($row=$chart_result->fetch_assoc()){


    $chart_data[]=$row;


}



include "../includes/student_header.php";

include "../includes/student_navbar.php";

include "../includes/student_sidebar.php";


?>

<!-- MAIN CONTENT -->

<div class="main-content">


<div class="container-fluid">



<!-- PAGE HEADER -->

<div class="page-header">


<div>

<h2>

<i class="fas fa-home"></i>

Student Dashboard

</h2>


<p class="text-muted">

Welcome back,

<strong>

<?= htmlspecialchars($student['first_name']." ".$student['last_name']); ?>

</strong>

</p>


</div>


</div>





<!-- STATISTICS CARDS -->


<div class="row">



<div class="col-lg-3 col-md-6 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-primary">


<i class="fas fa-book"></i>


</div>



<div>


<h6>

Available Exams

</h6>


<h2>

<?= $available_exams; ?>

</h2>


</div>


</div>


</div>







<div class="col-lg-3 col-md-6 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-success">


<i class="fas fa-check-circle"></i>


</div>



<div>


<h6>

Completed

</h6>


<h2>

<?= $completed_exams; ?>

</h2>


</div>


</div>


</div>







<div class="col-lg-3 col-md-6 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-warning">


<i class="fas fa-clock"></i>


</div>



<div>


<h6>

Pending

</h6>


<h2>

<?= $pending_exams; ?>

</h2>


</div>


</div>


</div>







<div class="col-lg-3 col-md-6 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-info">


<i class="fas fa-chart-line"></i>


</div>



<div>


<h6>

Average Score

</h6>


<h2>

<?= $average_score; ?>%

</h2>


</div>


</div>


</div>



</div>







<!-- STUDENT PROFILE CARD -->


<div class="row mb-4">


<div class="col-md-12">


<div class="card shadow">


<div class="card-header">

<i class="fas fa-user"></i>

Student Information

</div>



<div class="card-body">



<div class="row">



<div class="col-md-3">


<strong>Name</strong>

<br>

<?= 
htmlspecialchars(
$student['first_name']." ".$student['last_name']
);
?>


</div>




<div class="col-md-3">


<strong>Email</strong>

<br>

<?= htmlspecialchars($student['email']); ?>


</div>





<div class="col-md-3">


<strong>Admission No</strong>

<br>

<?= htmlspecialchars($student['admission_no']); ?>


</div>





<div class="col-md-3">


<strong>Course</strong>

<br>

<?= htmlspecialchars($student['course_name']); ?>


</div>



</div>



</div>


</div>


</div>


</div>









<!-- AVAILABLE EXAMS -->


<div class="card shadow mb-4">


<div class="card-header">


<i class="fas fa-file-alt"></i>

Available Exams


</div>



<div class="card-body">


<div class="table-responsive">



<table class="table table-bordered table-striped">


<thead>


<tr>

<th>#</th>

<th>Exam</th>

<th>Duration</th>

<th>Total Marks</th>

<th>Pass Mark</th>

<th>Action</th>


</tr>


</thead>



<tbody>



<?php


$count = 1;


if($exam_list && $exam_list->num_rows > 0){



while($exam = $exam_list->fetch_assoc()){


?>


<tr>


<td>

<?= $count++; ?>

</td>



<td>

<?= htmlspecialchars($exam['title']); ?>

</td>



<td>

<?= $exam['duration']; ?> Minutes

</td>



<td>

<?= $exam['total_marks']; ?>

</td>



<td>

<?= $exam['pass_mark']; ?>

</td>



<td>


<a href="instructions.php?id=<?= $exam['id']; ?>"

class="btn btn-primary btn-sm">


<i class="fas fa-play"></i>

Start


</a>


</td>


</tr>



<?php


}



}else{


?>


<tr>


<td colspan="6" class="text-center">

No Active Exams Available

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









<!-- RECENT RESULTS -->


<div class="card shadow mb-4">


<div class="card-header">


<i class="fas fa-chart-bar"></i>

Recent Results


</div>



<div class="card-body">



<div class="table-responsive">



<table class="table table-bordered">



<thead>


<tr>

<th>Exam</th>

<th>Score</th>

<th>Percentage</th>

<th>Grade</th>

<th>Status</th>


</tr>


</thead>



<tbody>



<?php


if($recent_results->num_rows > 0){



while($row=$recent_results->fetch_assoc()){


?>



<tr>


<td>

<?= htmlspecialchars($row['title']); ?>

</td>



<td>

<?= $row['score']; ?>

</td>



<td>

<?= $row['percentage']; ?>%

</td>



<td>

<?= $row['grade']; ?>

</td>



<td>


<?php if(
$row['grade']=="A" ||
$row['grade']=="B" ||
$row['grade']=="C"
){ ?>


<span class="badge bg-success">

PASS

</span>


<?php }else{ ?>


<span class="badge bg-danger">

FAIL

</span>


<?php } ?>


</td>


</tr>



<?php


}



}else{


?>


<tr>

<td colspan="5" class="text-center">

No Results Found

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









<!-- PERFORMANCE CHART -->


<div class="card shadow">


<div class="card-header">


<i class="fas fa-chart-line"></i>

Performance Overview


</div>



<div class="card-body">


<canvas id="performanceChart"></canvas>


</div>


</div>






</div>

</div>






<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>


const ctx =
document.getElementById('performanceChart');



new Chart(ctx, {


type:'line',



data:{


labels:[

<?php

foreach($chart_data as $data){

echo "'".$data['title']."',";

}

?>

],


datasets:[{


label:'Percentage',


data:[

<?php

foreach($chart_data as $data){

echo $data['percentage'].",";

}

?>

],


borderWidth:3


}]


},


options:{


responsive:true


}


});


</script>





<?php


include "../includes/student_footer.php";


?>