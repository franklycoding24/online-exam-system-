<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


if(isset($_POST['save'])){


$fname=$_POST['first_name'];

$lname=$_POST['last_name'];

$email=$_POST['email'];

$admission=$_POST['admission_no'];

$phone=$_POST['phone'];

$gender=$_POST['gender'];

$course=$_POST['course_id'];

$year=$_POST['year'];

$password=password_hash(
"Student@123",
PASSWORD_DEFAULT
);



$conn->begin_transaction();


try{


$stmt=$conn->prepare("
INSERT INTO users
(email,password,role,status)

VALUES(?,?,?,?)
");


$role="student";

$status="active";


$stmt->bind_param(
"ssss",
$email,
$password,
$role,
$status
);


$stmt->execute();



$user_id=$conn->insert_id;



$stmt2=$conn->prepare("
INSERT INTO students

(
user_id,
admission_no,
first_name,
last_name,
gender,
phone,
course_id,
year_of_study
)

VALUES(?,?,?,?,?,?,?,?)

");



$stmt2->bind_param(
"isssssii",
$user_id,
$admission,
$fname,
$lname,
$gender,
$phone,
$course,
$year
);



$stmt2->execute();



$conn->commit();



header("Location: manage_students.php");


}
catch(Exception $e){

$conn->rollback();

echo $e->getMessage();

}



}


?>


<?php include "../includes/header.php"; ?>


<div class="container mt-4">


<h3>Add Student</h3>


<form method="POST">


<input class="form-control mb-3"
name="first_name"
placeholder="First Name">


<input class="form-control mb-3"
name="last_name"
placeholder="Last Name">


<input class="form-control mb-3"
name="email"
placeholder="Email">


<input class="form-control mb-3"
name="admission_no"
placeholder="Admission Number">


<input class="form-control mb-3"
name="phone"
placeholder="Phone">



<select name="gender"
class="form-control mb-3">


<option>Male</option>

<option>Female</option>


</select>



<select name="course_id"
class="form-control mb-3">


<?php

$courses=$conn->query("
SELECT * FROM courses
");


while($c=$courses->fetch_assoc()){


echo "

<option value='{$c['id']}'>

{$c['course_name']}

</option>

";


}

?>


</select>



<select name="year"
class="form-control mb-3">


<option value="1">Year 1</option>

<option value="2">Year 2</option>

<option value="3">Year 3</option>

<option value="4">Year 4</option>


</select>



<button
name="save"
class="btn btn-success">

Save Student

</button>


</form>


</div>