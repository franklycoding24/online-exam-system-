<?php

if(!isset($page_title)){

    $page_title = "Student Portal";

}

?>

<!DOCTYPE html>

<html lang="en">


<head>


<meta charset="UTF-8">


<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>

<?= $page_title; ?>

</title>




<!-- Bootstrap -->

<link

href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

rel="stylesheet">





<!-- Font Awesome -->

<link

href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"

rel="stylesheet">





<!-- Chart JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>





<!-- Student CSS -->

<link

rel="stylesheet"

href="../assets/css/student.css">



</head>



<body>



<div class="student-wrapper">