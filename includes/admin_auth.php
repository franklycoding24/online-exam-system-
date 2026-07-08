<?php

require_once "../config/config.php";

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: ../authentication/login.php");
    exit();
}