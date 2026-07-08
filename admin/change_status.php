<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


if(!isset($_GET['id']) || !isset($_GET['status'])){

    header("Location: manage_exams.php");
    exit();

}



$id = intval($_GET['id']);

$status = $_GET['status'];



/*
|--------------------------------------------------------------------------
| VALIDATE STATUS
|--------------------------------------------------------------------------
*/


$allowed = [
    "Draft",
    "Published",
    "Closed"
];


if(!in_array($status,$allowed)){


    die("Invalid status");


}





/*
|--------------------------------------------------------------------------
| UPDATE EXAM STATUS
|--------------------------------------------------------------------------
*/


$stmt = $conn->prepare("

UPDATE exams

SET status=?

WHERE id=?

");



$stmt->bind_param(

"si",

$status,

$id

);



if($stmt->execute()){


    header("Location: manage_exams.php?updated=1");

    exit();



}else{


    die("Failed updating exam status");


}


?>