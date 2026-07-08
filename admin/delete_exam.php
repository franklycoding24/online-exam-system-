<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

if(!isset($_GET['id'])){

    header("Location: manage_exams.php");
    exit();

}

$id=intval($_GET['id']);

$conn->begin_transaction();

try{

/*
exam_attempt_questions, results and student_answers all have
ON DELETE CASCADE back to exam_attempts, so removing the attempts
here is enough to clean up everything tied to this exam.
*/

$stmt=$conn->prepare("

DELETE FROM exam_attempts

WHERE exam_id=?

");

$stmt->bind_param("i",$id);

$stmt->execute();

$stmt=$conn->prepare("

DELETE FROM exams

WHERE id=?

");

$stmt->bind_param("i",$id);

$stmt->execute();

$conn->commit();

header("Location: manage_exams.php?success=deleted");

exit();

}catch(Exception $e){

$conn->rollback();

die($e->getMessage());

}

?>