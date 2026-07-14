<?php

require_once '../config/config.php';
require_once '../config/includes/admin_auth.php';
require_once "../config/includes/functions.php";


$page_title="Admin Dashboard";



$totalStudents = getTotalStudents();

$totalExams = getTotalExams();

$totalQuestions = getTotalQuestions();

$totalAttempts = getTotalAttempts();

$passRate = getPassRate();



include "../config/includes/header.php";

include "../config/includes/navbar.php";

include "../config/includes/sidebar.php";

?>



<div class="dashboard-container">


<div class="page-header">

<h2>
Dashboard
</h2>

<p>
Welcome back, Administrator
</p>

</div>





<div class="row g-4">



<!-- STUDENTS -->

<div class="col-xl-3 col-md-6">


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


<span>
Registered Students
</span>


</div>


</div>


</div>





<!-- EXAMS -->


<div class="col-xl-3 col-md-6">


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


<span>
Available Exams
</span>


</div>


</div>


</div>







<!-- QUESTIONS -->


<div class="col-xl-3 col-md-6">


<div class="dashboard-card">


<div class="card-icon bg-warning">

<i class="fas fa-question-circle"></i>

</div>


<div>


<h6>
Questions
</h6>


<h2>
<?= $totalQuestions ?>
</h2>


<span>
Question Bank
</span>


</div>


</div>


</div>







<!-- ATTEMPTS -->


<div class="col-xl-3 col-md-6">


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


<span>
Exam Attempts
</span>


</div>


</div>


</div>



</div>





<!-- CHART SECTION -->


<div class="row mt-5 g-4">



<div class="col-lg-4">


<div class="dashboard-panel">


<div class="panel-title">

Pass Rate

</div>



<div class="pass-rate">


<h1>

<?= $passRate ?>%

</h1>


<p>
Overall Student Performance
</p>


</div>



</div>


</div>






<div class="col-lg-8">


<div class="dashboard-panel">


<div class="panel-title">

Exam Performance

</div>



<div class="chart-area">


<canvas id="performanceChart"></canvas>


</div>



</div>


</div>




</div>



</div>



<?php

include'../includes/footer.php';

?>