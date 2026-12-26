<?php

// Database connection
require_once "../includes/db.php";

$id = $_GET['id'];

// Get the post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post Not Found");
}

// Get the name of the post category
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$post['category_id']]);
$category = $stmt->fetch();

$active = "posts";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <a href="manage-posts.php" class="back-link">
                &larr; Back to posts
            </a>

            <div class="card shadow-sm border-0 mt-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                        <div>

                            <h2 class="fw-bold page-title mb-2">
                                <?php echo $post['title']; ?>
                            </h2>

                            <p class="text-secondary mb-0">
                                Post ID: <?php echo $post['id']; ?>
                                &nbsp;|&nbsp;
                                Category: <?php echo $category['name']; ?>
                                &nbsp;|&nbsp;
                                Added on <?php echo $post['created_at']; ?>
                            </p>

                        </div>

                        <?php if ($post['status'] == 'Published') { ?>

                            <span class="badge bg-success fs-6">
                                Published
                            </span>

                        <?php } else { ?>

                            <span class="badge bg-warning text-dark fs-6">
                                Draft
                            </span>

                        <?php } ?>

                    </div>

                    <?php if ($post['image'] != "") { ?>

                        <img src="../images/<?php echo $post['image']; ?>"
                             class="img-fluid rounded my-4"
                             style="max-height: 320px; object-fit: cover;"
                             alt="Post Image">

                    <?php } ?>

                    <div class="post-content mt-3" style="font-size: 16px; white-space: pre-line;">
                        <?php echo $post['content']; ?>
                    </div>

                    <hr class="my-4">

                    <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="btn btn-success">
                        Update Post
                    </a>

                    <a href="delete-post.php?id=<?php echo $post['id']; ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Are you sure you want to delete this post?')">
                        Delete
                    </a>

                    <a href="manage-posts.php" class="btn btn-outline-secondary">
                        Cancel
                    </a>

                </div>

            </div>

        </div>

<?php include "includes/footer.php"; ?>
