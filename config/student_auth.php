<?php

session_start();



if(!isset($_SESSION['user_id'])){


header(
"Location: ../authentication/login.php"
);


exit();


}



if($_SESSION['role']!="student"){


header(
"Location: ../authentication/login.php"
);


exit();


}



?>