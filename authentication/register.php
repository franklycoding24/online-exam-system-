<?php
require_once "../config/config.php";
require_once "../includes/functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name    = clean($_POST['first_name']);
    $last_name     = clean($_POST['last_name']);
    $email         = clean($_POST['email']);
    $admission_no  = clean($_POST['admission_no']);
    $gender        = clean($_POST['gender']);
    $phone         = clean($_POST['phone']);
    $course_id     = (int) $_POST['course_id'];
    $year          = (int) $_POST['year'];
    $password      = $_POST['password'];
    $confirm       = $_POST['confirm_password'];

    if ($password != $confirm) {

        setFlash("error","Passwords do not match.");

    } else {

        // Check Email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){

            setFlash("error","Email already exists.");

        } else {

            // Check Admission Number
            $stmt2 = $conn->prepare("
                SELECT id
                FROM students
                WHERE admission_no=?
            ");

            $stmt2->bind_param("s",$admission_no);

            $stmt2->execute();

            $stmt2->store_result();

            if($stmt2->num_rows>0){

                setFlash("error","Admission number already exists.");

            }else{

                $conn->begin_transaction();

                try{

                    $hash=password_hash($password,PASSWORD_DEFAULT);

                    $role="student";

                    $status="active";

                    $insertUser=$conn->prepare("
                        INSERT INTO users
                        (email,password,role,status)
                        VALUES(?,?,?,?)
                    ");

                    $insertUser->bind_param(
                        "ssss",
                        $email,
                        $hash,
                        $role,
                        $status
                    );

                    $insertUser->execute();

                    $user_id=$conn->insert_id;

                    $insertStudent=$conn->prepare("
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

                        VALUES
                        (?,?,?,?,?,?,?,?)
                    ");

                    $insertStudent->bind_param(
                        "isssssii",
                        $user_id,
                        $admission_no,
                        $first_name,
                        $last_name,
                        $gender,
                        $phone,
                        $course_id,
                        $year
                    );

                    $insertStudent->execute();

                    $conn->commit();

                    $_SESSION['success']="Registration Successful.";

                    redirect("login.php");

                }catch(Exception $e){

                    $conn->rollback();

                    setFlash("error",$e->getMessage());

                }

            }

        }

    }

}
?>


<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>First Name</label>
<input
type="text"
name="first_name"
class="form-control"
required>
</div>

<div class="col-md-6 mb-3">
<label>Last Name</label>
<input
type="text"
name="last_name"
class="form-control"
required>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input
type="email"
name="email"
class="form-control"
required>
</div>

<div class="col-md-6 mb-3">
<label>Admission Number</label>
<input
type="text"
name="admission_no"
class="form-control"
required>
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>

<select
name="gender"
class="form-control">

<option>Male</option>

<option>Female</option>

</select>

</div>

<div class="col-md-6 mb-3">
<label>Phone</label>

<input
type="text"
name="phone"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label>Course</label>

<select
name="course_id"
class="form-control">

<?php

$courses=$conn->query("
SELECT *
FROM courses
ORDER BY course_name
");

while($course=$courses->fetch_assoc()){

?>

<option
value="<?= $course['id']; ?>">

<?= $course['course_name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Year of Study</label>

<select
name="year"
class="form-control">

<option value="1">Year 1</option>

<option value="2">Year 2</option>

<option value="3">Year 3</option>

<option value="4">Year 4</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

</div>

<div class="d-grid">

<button
class="btn btn-success">

Register

</button>

</div>

</form>