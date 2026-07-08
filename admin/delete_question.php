<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


$id = $_GET['id'];


// Delete options first

$stmt=$conn->prepare("
DELETE FROM question_options
WHERE question_id=?
");


$stmt->bind_param(
"i",
$id
);


$stmt->execute();



// Delete question

$stmt=$conn->prepare("
DELETE FROM questions
WHERE id=?
");


$stmt->bind_param(
"i",
$id
);


$stmt->execute();



header(
"Location: manage_questions.php"
);


exit();

?>