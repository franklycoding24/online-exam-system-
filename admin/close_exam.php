<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

if(!isset($_GET['id'])){

    header("Location: manage_exams.php");
    exit();

}

$id = intval($_GET['id']);

$stmt = $conn->prepare("

UPDATE exams

SET status='Closed'

WHERE id=?

");

$stmt->bind_param("i",$id);

$stmt->execute();

header("Location: manage_exams.php?success=closed");

exit();

?>