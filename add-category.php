<?php

// Database connection
require_once "../includes/db.php";

$message = "";
$message_type = "";

// Save the new category
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);

    if ($name == "") {

        $message = "Category name is required!";
        $message_type = "danger";

    } else {

        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);

        $message = "Category added successfully!";
        $message_type = "success";
    }
}

$active = "add-category";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <h2 class="fw-bold page-title">Add New Category</h2>

            <p class="text-secondary">
                Categories group the lessons on the website.
            </p>

            <?php if ($message != "") { ?>

                <div class="alert alert-<?php echo $message_type; ?> mt-4">
                    <?php echo $message; ?>
                </div>

            <?php } ?>

            <div class="card shadow-sm border-0 mt-4">

                <div class="card-body p-4">

                    <form method="POST">

                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control mb-4"
                               placeholder="Enter Category Name" required>

                        <button type="submit" class="btn btn-success">
                            Add Category
                        </button>

                        <a href="categories.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

<?php include "includes/footer.php"; ?>
