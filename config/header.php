<?php

if(!isset($page_title)){
    $page_title = "Admin Dashboard";
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">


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



<!-- DataTables -->

<link
href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css"
rel="stylesheet">



<!-- Admin CSS -->

<link
rel="stylesheet"
href="../assets/css/admin.css">


<!-- Chart JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</head>



<body>


<div class="wrapper">