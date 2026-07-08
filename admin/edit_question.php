<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";


$id=$_GET['id'];



// Get question

$stmt=$conn->prepare("
SELECT *
FROM questions
WHERE id=?
");


$stmt->bind_param(
"i",
$id
);


$stmt->execute();


$question=$stmt->get_result()->fetch_assoc();



// Get options

$options=$conn->query("
SELECT *
FROM question_options
WHERE question_id=$id
ORDER BY id
");



$optionData=[];


while($op=$options->fetch_assoc()){

$optionData[$op['option_label']]=$op;

}



if(isset($_POST['update'])){


$category=$_POST['category_id'];

$text=$_POST['question'];

$difficulty=$_POST['difficulty'];

$marks=$_POST['marks'];

$explanation=$_POST['explanation'];

$correct=$_POST['correct'];



$conn->begin_transaction();


try{


// Update Question

$update=$conn->prepare("

UPDATE questions SET

category_id=?,

question=?,

difficulty=?,

marks=?,

explanation=?

WHERE id=?

");



$update->bind_param(

"issisi",

$category,

$text,

$difficulty,

$marks,

$explanation,

$id

);



$update->execute();





// Update Options


$optionsArray=[

"A"=>$_POST['option_a'],

"B"=>$_POST['option_b'],

"C"=>$_POST['option_c'],

"D"=>$_POST['option_d']

];



foreach($optionsArray as $label=>$value){


$isCorrect =
($label==$correct)?1:0;



$updateOption=$conn->prepare("

UPDATE question_options

SET

option_text=?,

is_correct=?

WHERE

question_id=?

AND

option_label=?

");



$updateOption->bind_param(

"siis",

$value,

$isCorrect,

$id,

$label

);



$updateOption->execute();


}



$conn->commit();



header(
"Location: manage_questions.php"
);


exit();


}

catch(Exception $e){


$conn->rollback();

echo $e->getMessage();

}


}



?>



<?php

$page_title="Edit Question";


include "../includes/header.php";

include "../includes/navbar.php";

include "../includes/sidebar.php";


?>



<div class="container-fluid">


<h3>

Edit Question

</h3>



<form method="POST">



<label>Category</label>

<select

name="category_id"

class="form-control mb-3">


<?php


$cats=$conn->query("
SELECT *
FROM categories
");


while($cat=$cats->fetch_assoc()){


$selected="";


if($cat['id']==$question['category_id']){

$selected="selected";

}



echo "

<option 
value='{$cat['id']}'
$selected>

{$cat['category_name']}

</option>

";


}


?>


</select>




<textarea

name="question"

class="form-control mb-3">


<?= $question['question']; ?>


</textarea>




<select

name="difficulty"

class="form-control mb-3">


<option>

<?= $question['difficulty']; ?>

</option>


<option>Easy</option>

<option>Medium</option>

<option>Hard</option>


</select>



<input

type="number"

name="marks"

value="<?= $question['marks']; ?>"

class="form-control mb-3"

>



<input

name="option_a"

class="form-control mb-3"

value="<?= $optionData['A']['option_text']; ?>"

>



<input

name="option_b"

class="form-control mb-3"

value="<?= $optionData['B']['option_text']; ?>"

>



<input

name="option_c"

class="form-control mb-3"

value="<?= $optionData['C']['option_text']; ?>"

>



<input

name="option_d"

class="form-control mb-3"

value="<?= $optionData['D']['option_text']; ?>"

>




<label>
Correct Answer
</label>


<select

name="correct"

class="form-control mb-3">



<?php


foreach(['A','B','C','D'] as $letter){



$selected="";



if(
$optionData[$letter]['is_correct']
){

$selected="selected";

}



echo "

<option
$selected>

$letter

</option>

";


}


?>


</select>




<textarea

name="explanation"

class="form-control mb-3">


<?= $question['explanation']; ?>


</textarea>




<button

name="update"

class="btn btn-primary">


Update Question


</button>



<a href="manage_questions.php"

class="btn btn-secondary">

Back

</a>



</form>


</div>



<?php

include "../includes/footer.php";

?>