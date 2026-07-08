<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


$id = $_GET['id'];


// Fetch student

$stmt=$conn->prepare("
SELECT *
FROM students
WHERE id=?
");


$stmt->bind_param(
"i",
$id
);


$stmt->execute();


$student=$stmt->get_result()->fetch_assoc();




// Update student

if(isset($_POST['update'])){


$first=$_POST['first_name'];

$last=$_POST['last_name'];

$phone=$_POST['phone'];

$gender=$_POST['gender'];

$course=$_POST['course_id'];

$year=$_POST['year'];



$stmt=$conn->prepare("
UPDATE students

SET

first_name=?,

last_name=?,

phone=?,

gender=?,

course_id=?,

year_of_study=?

WHERE id=?

");



$stmt->bind_param(
"ssssiii",
$first,
$last,
$phone,
$gender,
$course,
$year,
$id
);



$stmt->execute();



header(
"Location: manage_students.php"
);


exit();


}


?>


<?php

$page_title="Edit Student";

include "../includes/header.php";

include "../includes/navbar.php";

include "../includes/sidebar.php";

?>


<div class="container-fluid">


<h3>

Edit Student

</h3>


<form method="POST">


<div class="row">


<div class="col-md-6 mb-3">

<label>
First Name
</label>


<input

type="text"

name="first_name"

value="<?= $student['first_name']; ?>"

class="form-control"

>


</div>



<div class="col-md-6 mb-3">

<label>
Last Name
</label>


<input

type="text"

name="last_name"

value="<?= $student['last_name']; ?>"

class="form-control"

>


</div>




<div class="col-md-6 mb-3">


<label>
Phone
</label>


<input

type="text"

name="phone"

value="<?= $student['phone']; ?>"

class="form-control"

>


</div>




<div class="col-md-6 mb-3">


<label>
Gender
</label>


<select name="gender"
class="form-control">


<option>

<?= $student['gender']; ?>

</option>


<option>Male</option>

<option>Female</option>


</select>


</div>





<div class="col-md-6 mb-3">

<label>
Course
</label>


<select name="course_id"
class="form-control">


<?php


$courses=$conn->query("
SELECT *
FROM courses
");


while($course=$courses->fetch_assoc()){


$selected="";


if(
$course['id']==$student['course_id']
){

$selected="selected";

}



echo "

<option 
value='{$course['id']}'
$selected>

{$course['course_name']}

</option>

";


}


?>


</select>


</div>





<div class="col-md-6 mb-3">

<label>
Year Of Study
</label>


<select name="year"
class="form-control">


<option>
<?= $student['year_of_study']; ?>
</option>


<option value="1">
Year 1
</option>


<option value="2">
Year 2
</option>


<option value="3">
Year 3
</option>


<option value="4">
Year 4
</option>


</select>


</div>


</div>




<button
name="update"
class="btn btn-primary">


Update Student


</button>



<a href="manage_students.php"
class="btn btn-secondary">

Back

</a>



</form>


</div>


<?php

include "../includes/footer.php";

?>