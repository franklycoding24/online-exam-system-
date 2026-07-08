<?php

require_once __DIR__ . '/../config/config.php';

if(!isset($_SESSION['user_id'])){

    $_SESSION['error']="Please login first.";

    header("Location: ".BASE_URL."authentication/login.php");

    exit();

}

?>