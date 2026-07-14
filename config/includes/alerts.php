<?php

if(isset($_SESSION['success'])){

?>

<script>

document.addEventListener("DOMContentLoaded",function(){

Swal.fire({

icon:"success",

title:"Success",

text:"<?= addslashes($_SESSION['success']); ?>",

timer:2000,

showConfirmButton:false

});

});

</script>

<?php

unset($_SESSION['success']);

}

?>

<?php

if(isset($_SESSION['error'])){

?>

<script>

document.addEventListener("DOMContentLoaded",function(){

Swal.fire({

icon:"error",

title:"Error",

text:"<?= addslashes($_SESSION['error']); ?>"

});

});

</script>

<?php

unset($_SESSION['error']);

}

?>