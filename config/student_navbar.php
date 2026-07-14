<nav class="navbar navbar-expand-lg student-navbar">

<div class="container-fluid">


<!-- SIDEBAR TOGGLE -->

<button 
class="btn sidebar-btn"
id="studentSidebarToggle">

<i class="fas fa-bars"></i>

</button>




<!-- BRAND -->

<a class="navbar-brand ms-3">

<i class="fas fa-graduation-cap"></i>

Student Portal

</a>





<!-- PROFILE -->

<div class="ms-auto">


<div class="dropdown">


<button

class="btn student-profile dropdown-toggle"

data-bs-toggle="dropdown">


<i class="fas fa-user-circle"></i>


<?= htmlspecialchars($_SESSION['email'] ?? 'Student'); ?>


</button>




<ul class="dropdown-menu dropdown-menu-end">


<li>

<a class="dropdown-item"

href="profile.php">

<i class="fas fa-user"></i>

Profile

</a>

</li>




<li>

<hr class="dropdown-divider">

</li>





<li>


<a class="dropdown-item text-danger"

href="../authentication/logout.php">


<i class="fas fa-sign-out-alt"></i>


Logout


</a>


</li>


</ul>


</div>


</div>



</div>


</nav>