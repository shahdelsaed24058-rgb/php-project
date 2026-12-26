<?php

// Database connection
require_once "../includes/db.php";

$id = $_GET['id'];

// Get the post we want to update
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post Not Found");
}

// Save the changes
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    // Keep the old image if the admin did not choose a new one
    $image_name = $post['image'];

    if ($_FILES['image']['name'] != "") {

        $image_tmp = $_FILES['image']['tmp_name'];
        $image_name = $_FILES['image']['name'];

        move_uploaded_file($image_tmp, "../images/" . $image_name);
    }

    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, category_id = ?, status = ?, image = ? WHERE id = ?");
    $stmt->execute([$title, $content, $category_id, $status, $image_name, $id]);

    header("Location: manage-posts.php?updated=1");
    exit();
}

// Get the categories for the select
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();

$active = "posts";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <h2 class="fw-bold page-title">Update Post</h2>

            <p class="text-secondary">
                Post ID: <?php echo $post['id']; ?>
            </p>

            <div class="card shadow-sm border-0 mt-4">

                <div class="card-body p-4">

                    <form method="POST" enctype="multipart/form-data">

                        <label class="form-label">Post Title</label>
                        <input type="text" name="title" class="form-control mb-3"
                               value="<?php echo $post['title']; ?>" required>

                        <label class="form-label">Post Content</label>
                        <textarea name="content" class="form-control mb-3" rows="10"
                                  required><?php echo $post['content']; ?></textarea>

                        <label class="form-label">Current Image</label>

                        <div class="mb-3">
                            <?php if ($post['image'] != "") { ?>
                                <img src="../images/<?php echo $post['image']; ?>"
                                     width="120"
                                     height="90"
                                     style="object-fit: cover;"
                                     class="rounded"
                                     alt="Post Image">
                            <?php } else { ?>
                                <p class="text-secondary mb-0">No image</p>
                            <?php } ?>
                        </div>

                        <label class="form-label">Change Image</label>
                        <input type="file" name="image" class="form-control mb-3">
                        <div class="form-text mb-3">
                            Leave this empty to keep the current image.
                        </div>

                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select mb-3">

                            <?php foreach ($categories as $category) : ?>

                                <option value="<?php echo $category['id']; ?>"
                                    <?php if ($category['id'] == $post['category_id']) { echo "selected"; } ?>>

                                    <?php echo $category['name']; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <label class="form-label">Status</label>
                        <select name="status" class="form-select mb-4">

                            <option value="Published" <?php if ($post['status'] == 'Published') { echo "selected"; } ?>>
                                Published
                            </option>

                            <option value="Draft" <?php if ($post['status'] == 'Draft') { echo "selected"; } ?>>
                                Draft
                            </option>

                        </select>

                        <button type="submit" class="btn btn-success">
                            Update Post
                        </button>

                        <a href="manage-posts.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

<?php include "includes/footer.php"; ?>
