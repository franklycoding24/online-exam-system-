<?php

require_once "../config/config.php";

// Check if user is logged in
if (isset($_SESSION['user_id'])) {

    $user_id = $_SESSION['user_id'];
    $activity = "Logged out of the system";
    $ip = $_SERVER['REMOTE_ADDR'];
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    // Save activity log
    $stmt = $conn->prepare("
        INSERT INTO activity_logs
        (
            user_id,
            activity,
            ip_address,
            user_agent
        )
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isss",
        $user_id,
        $activity,
        $ip,
        $agent
    );

    $stmt->execute();
    $stmt->close();
}

// Destroy session
session_unset();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();

?>