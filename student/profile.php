<?php

require_once "../includes/student_auth.php";
require_once "../config/config.php";


$page_title = "My Profile";


$user_id = $_SESSION['user_id'];



/*
|--------------------------------------------------------------------------
| GET STUDENT DATA
|--------------------------------------------------------------------------
*/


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




/*
|--------------------------------------------------------------------------
| UPDATE PHONE
|--------------------------------------------------------------------------
*/


if(isset($_POST['update'])){


$phone = $_POST['phone'];



$stmt = $conn->prepare("

UPDATE students

SET phone=?

WHERE user_id=?

");



$stmt->bind_param(
"si",
$phone,
$user_id
);



if($stmt->execute()){


$_SESSION['success']="Profile updated successfully";


header("Location: profile.php");

exit();


}



}



include "../includes/student_header.php";
include "../includes/student_navbar.php";
include "../includes/student_sidebar.php";


?>



<div class="main-content">


<div class="container-fluid">



<div class="page-header">


<h2>

<i class="fas fa-user"></i>

My Profile

</h2>


<p class="text-muted">

Manage your personal information

</p>


</div>





<?php if(isset($_SESSION['success'])){ ?>


<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>


<?php 

unset($_SESSION['success']);

} ?>







<div class="card shadow">


<div class="card-header">

Student Information

</div>



<div class="card-body">



<form method="POST">



<div class="row">



<div class="col-md-6 mb-3">


<label class="form-label">

First Name

</label>


<input

type="text"

class="form-control"

value="<?= htmlspecialchars($student['first_name']); ?>"

readonly>


</div>





<div class="col-md-6 mb-3">


<label class="form-label">

Last Name

</label>


<input

type="text"

class="form-control"

value="<?= htmlspecialchars($student['last_name']); ?>"

readonly>


</div>





<div class="col-md-6 mb-3">


<label class="form-label">

Email

</label>


<input

type="email"

class="form-control"

value="<?= htmlspecialchars($student['email']); ?>"

readonly>


</div>





<div class="col-md-6 mb-3">


<label class="form-label">

Admission Number

</label>


<input

type="text"

class="form-control"

value="<?= htmlspecialchars($student['admission_no']); ?>"

readonly>


</div>





<div class="col-md-6 mb-3">


<label class="form-label">

Course

</label>


<input

type="text"

class="form-control"

value="<?= htmlspecialchars($student['course_name']); ?>"

readonly>


</div>





<div class="col-md-6 mb-3">


<label class="form-label">

Year Of Study

</label>


<input

type="text"

class="form-control"

value="<?= htmlspecialchars($student['year_of_study']); ?>"

readonly>


</div>






<div class="col-md-6 mb-3">


<label class="form-label">

Gender

</label>


<input

type="text"

class="form-control"

value="<?= htmlspecialchars($student['gender']); ?>"

readonly>


</div>







<div class="col-md-6 mb-3">


<label class="form-label">

Phone Number

</label>


<input

type="text"

name="phone"

class="form-control"

value="<?= htmlspecialchars($student['phone']); ?>">


</div>



</div>




<button

type="submit"

name="update"

class="btn btn-primary">


<i class="fas fa-save"></i>

Update Profile


</button>



</form>



</div>


</div>



</div>


</div>




<?php

include "../includes/student_footer.php";

?>