<?php

require_once "config/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit();
}

if ($_SESSION['role'] === "admin") {
    header("Location: admin/dashboard.php");
    exit();
}

if ($_SESSION['role'] === "student") {
    header("Location: student/dashboard.php");
    exit();
}