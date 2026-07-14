<?php
require_once "../config/config.php";
require_once '../config/includes/functions.php';

// If already logged in
if (isLoggedIn()) {

    if (isAdmin()) {
        redirect("../admin/dashboard.php");
    }

    if (isStudent()) {
        redirect("../student/dashboard.php");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = clean($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        setFlash("error", "All fields are required.");

    } else {

        $stmt = $conn->prepare("
            SELECT *
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if ($user['status'] !== 'active') {

                setFlash("error", "Your account is inactive.");

            } elseif (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];

                // Update last login
                $update = $conn->prepare("
                    UPDATE users
                    SET last_login = NOW()
                    WHERE id = ?
                ");

                $update->bind_param("i", $user['id']);
                $update->execute();

                // Log activity
                $activity = "Logged into the system";

                $ip = $_SERVER['REMOTE_ADDR'];

                $agent = $_SERVER['HTTP_USER_AGENT'];

                $log = $conn->prepare("
                    INSERT INTO activity_logs
                    (
                        user_id,
                        activity,
                        ip_address,
                        user_agent
                    )
                    VALUES(?,?,?,?)
                ");

                $log->bind_param(
                    "isss",
                    $user['id'],
                    $activity,
                    $ip,
                    $agent
                );

                $log->execute();

                if ($user['role'] == "admin") {

                    redirect("../admin/dashboard.php");

                } else {

                    redirect("../student/dashboard.php");

                }

            } else {

                setFlash("error", "Incorrect password.");

            }

        } else {

            setFlash("error", "Account not found.");

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Login</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-5">

<div class="card shadow">

<div class="card-body">

<h3 class="text-center">

Online Examination System

</h3>

<hr>

<?php
if(isset($_SESSION['error'])){
?>

<div class="alert alert-danger">

<?= $_SESSION['error']; ?>

</div>

<?php
unset($_SESSION['error']);
}
?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="d-grid">

<button
class="btn btn-primary">

<i class="fas fa-sign-in-alt"></i>

Login

</button>

</div>

</form>

<hr>

<div class="text-center">

<a href="forgot_password.php">

Forgot Password?

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>