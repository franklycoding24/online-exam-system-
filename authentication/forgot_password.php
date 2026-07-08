<?php

require_once "../config/config.php";
require_once "../includes/functions.php";


if($_SERVER['REQUEST_METHOD']=="POST"){


    $email = clean($_POST['email']);



    $stmt=$conn->prepare("
        SELECT id
        FROM users
        WHERE email=?
    ");


    $stmt->bind_param(
        "s",
        $email
    );


    $stmt->execute();


    $result=$stmt->get_result();



    if($result->num_rows==1){


        $user=$result->fetch_assoc();


        // Generate token

        $token = bin2hex(
            random_bytes(32)
        );


        // Token expires after 30 minutes

        $expiry=date(
            "Y-m-d H:i:s",
            strtotime("+30 minutes")
        );



        $insert=$conn->prepare("
            INSERT INTO password_resets
            (
                user_id,
                token,
                expires_at
            )

            VALUES(?,?,?)
        ");



        $insert->bind_param(
            "iss",
            $user['id'],
            $token,
            $expiry
        );



        $insert->execute();



        /*
        Later:
        Send email containing:

        reset_password.php?token=$token

        */


        setFlash(
            "success",
            "Password reset link generated."
        );



    }else{


        setFlash(
            "error",
            "Email not found."
        );


    }

}

?>


<form method="POST">


<label>Email Address</label>

<input
type="email"
name="email"
class="form-control"
required>


<button class="btn btn-primary mt-3">

Send Reset Link

</button>


</form>