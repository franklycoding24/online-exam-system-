<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


$page_title="Reports";


include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";



/*
=================================
SYSTEM STATISTICS
=================================
*/


$totalStudents = 0;
$totalExams = 0;
$totalQuestions = 0;
$totalAttempts = 0;



$query = $conn->query(
"SELECT COUNT(*) AS total FROM students"
);

if($query){

$row=$query->fetch_assoc();

$totalStudents=$row['total'];

}




$query = $conn->query(
"SELECT COUNT(*) AS total FROM exams"
);

if($query){

$row=$query->fetch_assoc();

$totalExams=$row['total'];

}




$query = $conn->query(
"SELECT COUNT(*) AS total FROM questions"
);

if($query){

$row=$query->fetch_assoc();

$totalQuestions=$row['total'];

}




$query = $conn->query(
"SELECT COUNT(*) AS total FROM exam_attempts"
);

if($query){

$row=$query->fetch_assoc();

$totalAttempts=$row['total'];

}






/*
=================================
PASS / FAIL REPORT
=================================
*/


$pass = 0;
$fail = 0;



$query=$conn->query("

SELECT 

grade,

COUNT(*) AS total


FROM results


GROUP BY grade

");



if($query){


while($row=$query->fetch_assoc()){


if(
$row['grade']=="A" ||
$row['grade']=="B" ||
$row['grade']=="C"
){

$pass += $row['total'];

}
else{

$fail += $row['total'];

}


}


}





/*
=================================
RECENT RESULTS
=================================
*/


$sql="

SELECT


students.first_name,

students.last_name,

exams.title,

results.score,

results.percentage,

results.grade



FROM results



INNER JOIN exam_attempts

ON results.attempt_id = exam_attempts.id



INNER JOIN students

ON exam_attempts.student_id = students.id



INNER JOIN exams

ON exam_attempts.exam_id = exams.id



ORDER BY results.id DESC



LIMIT 10


";



$recent=$conn->query($sql);



?>



<div class="container-fluid">



<div class="page-header">


<div>


<h2>

<i class="fas fa-file-alt"></i>

Reports

</h2>



<p class="text-muted">

System performance and examination statistics

</p>


</div>


</div>





<!-- STAT CARDS -->


<div class="row">



<div class="col-md-3 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-primary">

<i class="fas fa-users"></i>

</div>


<div>

<h6>

Students

</h6>


<h2>

<?= $totalStudents ?>

</h2>


</div>


</div>


</div>






<div class="col-md-3 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-success">

<i class="fas fa-file-alt"></i>

</div>


<div>

<h6>

Exams

</h6>


<h2>

<?= $totalExams ?>

</h2>


</div>


</div>


</div>






<div class="col-md-3 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-warning">

<i class="fas fa-question"></i>

</div>


<div>

<h6>

Questions

</h6>


<h2>

<?= $totalQuestions ?>

</h2>


</div>


</div>


</div>







<div class="col-md-3 mb-4">


<div class="dashboard-card">


<div class="card-icon bg-danger">

<i class="fas fa-clock"></i>

</div>


<div>

<h6>

Attempts

</h6>


<h2>

<?= $totalAttempts ?>

</h2>


</div>


</div>


</div>



</div>








<!-- PERFORMANCE -->


<div class="row">



<div class="col-md-6 mb-4">


<div class="card shadow">


<div class="card-header">

Performance Summary

</div>



<div class="card-body">


<h5>

Passed:

<span class="text-success">

<?= $pass ?>

</span>


</h5>




<h5>

Failed:

<span class="text-danger">

<?= $fail ?>

</span>


</h5>



</div>


</div>


</div>






<div class="col-md-6 mb-4">


<div class="card shadow">


<div class="card-header">

Performance Chart

</div>


<div class="card-body">


<canvas id="resultChart"></canvas>


</div>


</div>


</div>




</div>









<!-- RECENT RESULTS -->


<div class="card shadow">


<div class="card-header">

Recent Exam Results

</div>



<div class="card-body">


<div class="table-responsive">


<table class="table table-bordered table-striped">


<thead>

<tr>


<th>#</th>

<th>Student</th>

<th>Exam</th>

<th>Score</th>

<th>Percentage</th>

<th>Grade</th>


</tr>


</thead>



<tbody>


<?php


$count=1;



if($recent && $recent->num_rows > 0){



while($row=$recent->fetch_assoc()){


?>


<tr>


<td>

<?= $count++; ?>

</td>



<td>

<?=

$row['first_name']." ".$row['last_name'];

?>

</td>



<td>

<?= $row['title']; ?>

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



</tr>



<?php


}



}

else{


?>


<tr>

<td colspan="6"

class="text-center">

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







<script>


const ctx = document.getElementById('resultChart');


new Chart(ctx, {


type:'doughnut',


data:{


labels:[

"Passed",

"Failed"

],


datasets:[{

data:[

<?= $pass ?>,

<?= $fail ?>

]

}]


}


});


</script>




<?php

include "../includes/footer.php";

?>