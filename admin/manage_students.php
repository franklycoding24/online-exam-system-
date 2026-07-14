<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/online_exam_system/includes/admin_auth.php');
require_once "../config/config.php";


$page_title="Manage Students";


include "../includes/header.php";
include "../includes/navbar.php";
include($_SERVER['DOCUMENT_ROOT'] . '/online_exam_system/includes/sidebar.php');



$sql="

SELECT 

students.*,

users.email,

courses.course_name


FROM students


JOIN users

ON students.user_id = users.id


JOIN courses

ON students.course_id = courses.id


ORDER BY students.id DESC

";



$result=$conn->query($sql);


?>



<div class="container-fluid">



<!-- PAGE HEADER -->

<div class="page-header mb-4">


<div>


<h2>

<i class="fas fa-user-graduate"></i>

Students

</h2>


<p class="text-muted">

Manage registered students

</p>


</div>




<a href="add_student.php"

class="btn btn-primary">


<i class="fas fa-plus"></i>

Add Student


</a>



</div>





<!-- STUDENT TABLE CARD -->


<div class="card shadow">


<div class="card-body">



<div class="table-responsive">



<table 

class="table table-bordered table-striped"

id="studentTable">



<thead>


<tr>


<th>#</th>

<th>Name</th>

<th>Email</th>

<th>Admission</th>

<th>Course</th>

<th>Phone</th>

<th width="120">

Action

</th>


</tr>


</thead>




<tbody>


<?php


$count=1;



while($row=$result->fetch_assoc()){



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

<?= $row['email']; ?>

</td>



<td>

<?= $row['admission_no']; ?>

</td>



<td>

<?= $row['course_name']; ?>

</td>



<td>

<?= $row['phone']; ?>

</td>



<td>



<a href="edit_student.php?id=<?=$row['id']?>"

class="btn btn-warning btn-sm"

title="Edit">


<i class="fas fa-edit"></i>


</a>




<a 

onclick="return confirm('Delete student?')"

href="delete_student.php?id=<?=$row['id']?>"

class="btn btn-danger btn-sm"

title="Delete">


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



</div>



<?php

include "../includes/footer.php";

?>