<?php

// Database connection
require_once "../includes/db.php";

$message = "";

// Save the new post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    $image_name = "";

    // Upload the image if the admin chose one
    if ($_FILES['image']['name'] != "") {

        $image_tmp = $_FILES['image']['tmp_name'];
        $image_name = $_FILES['image']['name'];

        move_uploaded_file($image_tmp, "../images/" . $image_name);
    }

    $stmt = $pdo->prepare("INSERT INTO posts (title, content, category_id, status, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $content, $category_id, $status, $image_name]);

    $message = "Post added successfully!";
}

// Get the categories for the select
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();

$active = "add-post";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <h2 class="fw-bold page-title">Add New Post</h2>

            <p class="text-secondary">
                Write the lesson, choose its category and publish it.
            </p>

            <?php if ($message != "") { ?>

                <div class="alert alert-success mt-4">
                    <?php echo $message; ?>
                </div>

            <?php } ?>

            <div class="card shadow-sm border-0 mt-4">

                <div class="card-body p-4">

                    <form method="POST" enctype="multipart/form-data">

                        <label class="form-label">Post Title</label>
                        <input type="text" name="title" class="form-control mb-3" required>

                        <label class="form-label">Post Content</label>
                        <textarea name="content" class="form-control mb-3" rows="10" required></textarea>

                        <label class="form-label">Post Image</label>
                        <input type="file" name="image" class="form-control mb-3">

                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select mb-3">

                            <?php foreach ($categories as $category) : ?>

                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo $category['name']; ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                        <label class="form-label">Status</label>
                        <select name="status" class="form-select mb-4">

                            <option value="Published">Published</option>
                            <option value="Draft">Draft</option>

                        </select>

                        <button type="submit" class="btn btn-success">
                            Add Post
                        </button>

                        <a href="manage-posts.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

<?php include "includes/footer.php"; ?>
