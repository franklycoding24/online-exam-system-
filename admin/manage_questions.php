<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

$page_title = "Question Bank";

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

/*
|--------------------------------------------------------------------------
| FILTER CATEGORY
|--------------------------------------------------------------------------
*/

$categories = $conn->query("
    SELECT *
    FROM categories
    ORDER BY category_name ASC
");

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

if ($category_id > 0) {

    $stmt = $conn->prepare("
        SELECT
            questions.*,
            categories.category_name
        FROM questions
        INNER JOIN categories
            ON questions.category_id = categories.id
        WHERE questions.category_id = ?
        ORDER BY questions.id DESC
    ");

    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $conn->query("
        SELECT
            questions.*,
            categories.category_name
        FROM questions
        INNER JOIN categories
            ON questions.category_id = categories.id
        ORDER BY questions.id DESC
    ");

}

?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="fa fa-book"></i>
            Question Bank
        </h2>

        <a href="add_question.php" class="btn btn-primary">

            <i class="fa fa-plus"></i>

            Add Question

        </a>

    </div>

    <!-- Category Filter -->

    <div class="card shadow mb-3">

        <div class="card-body">

            <form method="GET" class="row">

                <div class="col-md-4">

                    <select
                        name="category"
                        class="form-control">

                        <option value="0">

                            All Categories

                        </option>

                        <?php while($cat = $categories->fetch_assoc()){ ?>

                            <option
                                value="<?= $cat['id']; ?>"
                                <?= ($category_id == $cat['id']) ? "selected" : ""; ?>>

                                <?= htmlspecialchars($cat['category_name']); ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="col-md-2">

                    <button class="btn btn-success w-100">

                        <i class="fa fa-filter"></i>

                        Filter

                    </button>

                </div>

                <div class="col-md-2">

                    <a
                        href="manage_questions.php"
                        class="btn btn-secondary w-100">

                        Reset

                    </a>

                </div>

            </form>

        </div>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-striped"
                    id="questionTable">

                    <thead class="table-dark">

                        <tr>

                            <th>#</th>

                            <th>Question</th>

                            <th>Category</th>

                            <th>Difficulty</th>

                            <th>Marks</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $count = 1;

                    if($result && $result->num_rows > 0){

                        while($q = $result->fetch_assoc()){

                    ?>

                        <tr>

                            <td><?= $count++; ?></td>

                            <td>

                                <?= htmlspecialchars(mb_strimwidth($q['question'],0,80,'...')); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($q['category_name']); ?>

                            </td>

                            <td>

                                <?php

                                if($q['difficulty']=="Easy"){

                                    echo '<span class="badge bg-success">Easy</span>';

                                }elseif($q['difficulty']=="Medium"){

                                    echo '<span class="badge bg-warning text-dark">Medium</span>';

                                }else{

                                    echo '<span class="badge bg-danger">Hard</span>';

                                }

                                ?>

                            </td>

                            <td>

                                <?= $q['marks']; ?>

                            </td>

                            <td>

                                <a
                                    href="edit_question.php?id=<?= $q['id']; ?>"
                                    class="btn btn-warning btn-sm">

                                    <i class="fa fa-edit"></i>

                                </a>

                                <a
                                    href="delete_question.php?id=<?= $q['id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this question?')">

                                    <i class="fa fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                    <?php

                        }

                    }else{

                    ?>

                        <tr>

                            <td colspan="6" class="text-center">

                                No questions found.

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>