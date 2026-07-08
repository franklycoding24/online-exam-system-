<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


$page_title="Settings";


include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";



?>



<div class="container-fluid">



<div class="page-header">


<div>

<h2>

<i class="fas fa-cog"></i>

System Settings

</h2>


<p class="text-muted">

Manage system configuration

</p>


</div>


</div>





<div class="row">



<!-- SYSTEM INFORMATION -->


<div class="col-md-6 mb-4">


<div class="card shadow">


<div class="card-header">

System Information

</div>



<div class="card-body">


<p>

<strong>System Name:</strong>

Online Examination System

</p>



<p>

<strong>Version:</strong>

1.0.0

</p>



<p>

<strong>Technology:</strong>

PHP + MySQL + JavaScript

</p>



<p>

<strong>Status:</strong>

<span class="badge bg-success">

Active

</span>

</p>



</div>


</div>


</div>






<!-- ADMIN PROFILE -->


<div class="col-md-6 mb-4">


<div class="card shadow">


<div class="card-header">

Administrator Profile

</div>



<div class="card-body">


<form>


<div class="mb-3">


<label class="form-label">

Username

</label>


<input 

type="text"

class="form-control"

value="Admin">


</div>





<div class="mb-3">


<label class="form-label">

Email

</label>


<input

type="email"

class="form-control"

value="admin@gmail.com">


</div>





<button class="btn btn-primary">


<i class="fas fa-save"></i>

Update Profile


</button>


</form>


</div>


</div>


</div>



</div>







<!-- CHANGE PASSWORD -->


<div class="card shadow mt-3">


<div class="card-header">

Change Password

</div>



<div class="card-body">


<form>



<div class="row">


<div class="col-md-4 mb-3">


<label>

Current Password

</label>


<input 

type="password"

class="form-control">


</div>




<div class="col-md-4 mb-3">


<label>

New Password

</label>


<input

type="password"

class="form-control">


</div>




<div class="col-md-4 mb-3">


<label>

Confirm Password

</label>


<input

type="password"

class="form-control">


</div>



</div>




<button class="btn btn-warning text-white">


<i class="fas fa-key"></i>

Change Password


</button>



</form>


</div>


</div>





</div>



<?php

include "../includes/footer.php";

?>