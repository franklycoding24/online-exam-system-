<?php

require_once "../includes/admin_auth.php";
require_once "../config/config.php";

if (isset($_POST['save'])) {

    $category   = $_POST['category_id'];
    $question   = trim($_POST['question']);
    $difficulty = $_POST['difficulty'];
    $marks      = $_POST['marks'];
    $user       = $_SESSION['user_id'];

    $conn->begin_transaction();

    try {

        // Insert Question
        $stmt = $conn->prepare("
            INSERT INTO questions
            (
                category_id,
                question,
                marks,
                difficulty,
                created_by
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "isisi",
            $category,
            $question,
            $marks,
            $difficulty,
            $user
        );

        $stmt->execute();

        $question_id = $conn->insert_id;

        // Prepare Option Insert
        $insert = $conn->prepare("
            INSERT INTO question_options
            (
                question_id,
                option_label,
                option_text,
                is_correct
            )
            VALUES (?, ?, ?, ?)
        ");

        $options = [
            "A" => trim($_POST['option_a']),
            "B" => trim($_POST['option_b']),
            "C" => trim($_POST['option_c']),
            "D" => trim($_POST['option_d'])
        ];

        $correct = $_POST['correct'];

        foreach ($options as $label => $text) {

            $is_correct = ($label == $correct) ? 1 : 0;

            $insert->bind_param(
                "issi",
                $question_id,
                $label,
                $text,
                $is_correct
            );

            $insert->execute();
        }

        $conn->commit();

        header("Location: manage_questions.php");
        exit();

    } catch (Exception $e) {

        $conn->rollback();
        die("Error: " . $e->getMessage());

    }
}

$page_title = "Add Question";

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

?>

<div class="container-fluid">

    <h3 class="mb-4">Add Question</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Category</label>

            <select
                name="category_id"
                class="form-control"
                required>

                <option value="">Select Category</option>

                <?php

                $cats = $conn->query("
                    SELECT *
                    FROM categories
                    ORDER BY category_name ASC
                ");

                while ($cat = $cats->fetch_assoc()) {

                    echo "<option value='{$cat['id']}'>
                            {$cat['category_name']}
                          </option>";
                }

                ?>

            </select>

        </div>

        <div class="mb-3">

            <label>Question</label>

            <textarea
                name="question"
                class="form-control"
                rows="4"
                required
                placeholder="Enter Question"></textarea>

        </div>

        <div class="mb-3">

            <label>Difficulty</label>

            <select
                name="difficulty"
                class="form-control"
                required>

                <option value="Easy">Easy</option>
                <option value="Medium">Medium</option>
                <option value="Hard">Hard</option>

            </select>

        </div>

        <div class="mb-3">

            <label>Marks</label>

            <input
                type="number"
                name="marks"
                class="form-control"
                value="1"
                min="1"
                required>

        </div>

        <div class="mb-3">

            <label>Option A</label>

            <input
                type="text"
                name="option_a"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Option B</label>

            <input
                type="text"
                name="option_b"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Option C</label>

            <input
                type="text"
                name="option_c"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Option D</label>

            <input
                type="text"
                name="option_d"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Correct Answer</label>

            <select
                name="correct"
                class="form-control"
                required>

                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>

            </select>

        </div>

        <button
            type="submit"
            name="save"
            class="btn btn-success">

            <i class="fa fa-save"></i> Save Question

        </button>

        <a
            href="manage_questions.php"
            class="btn btn-secondary">

            Back

        </a>

    </form>

</div>

<?php include "../includes/footer.php"; ?>