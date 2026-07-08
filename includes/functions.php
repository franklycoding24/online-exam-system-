<?php

require_once __DIR__ . '/../config/config.php';


/*
|--------------------------------------------------------------------------
| SESSION START
|--------------------------------------------------------------------------
*/

if(session_status() === PHP_SESSION_NONE){

    session_start();

}



/*
|--------------------------------------------------------------------------
| SANITIZE INPUT
|--------------------------------------------------------------------------
*/

function clean($data)
{
    global $conn;

    return htmlspecialchars(
        trim(
            $conn->real_escape_string($data)
        )
    );
}



/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

function redirect($url)
{
    header("Location: ".$url);
    exit();
}



/*
|--------------------------------------------------------------------------
| FLASH MESSAGE
|--------------------------------------------------------------------------
*/

function setFlash($type,$message)
{
    $_SESSION[$type]=$message;
}



/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/


function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}



function isAdmin()
{
    return isset($_SESSION['role'])
    &&
    $_SESSION['role']=="admin";
}



function isStudent()
{
    return isset($_SESSION['role'])
    &&
    $_SESSION['role']=="student";
}




/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD FUNCTIONS
|--------------------------------------------------------------------------
*/


function getTotalStudents()
{

    global $conn;


    $query=$conn->query("
        SELECT COUNT(*) AS total
        FROM students
    ");


    $data=$query->fetch_assoc();


    return $data['total'] ?? 0;

}





function getTotalExams()
{

    global $conn;


    $query=$conn->query("
        SELECT COUNT(*) AS total
        FROM exams
    ");


    $data=$query->fetch_assoc();


    return $data['total'] ?? 0;

}





function getTotalQuestions()
{

    global $conn;


    $query=$conn->query("
        SELECT COUNT(*) AS total
        FROM questions
    ");


    $data=$query->fetch_assoc();


    return $data['total'] ?? 0;

}





function getTotalAttempts()
{

    global $conn;


    $query=$conn->query("
        SELECT COUNT(*) AS total
        FROM exam_attempts
    ");


    $data=$query->fetch_assoc();


    return $data['total'] ?? 0;

}





function getPassRate()
{

    global $conn;


    $query=$conn->query("
        SELECT AVG(percentage) AS rate
        FROM results
    ");



    $data=$query->fetch_assoc();



    return round(
        $data['rate'] ?? 0,
        2
    );

}

?>