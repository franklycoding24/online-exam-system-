<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


$id=$_GET['id'];



$stmt=$conn->prepare("
DELETE FROM students
WHERE id=?
");


$stmt->bind_param(
"i",
$id
);


$stmt->execute();


header(
"Location: manage_students.php"
);

exit();

?>