<?php

// Database connection
require_once "../includes/db.php";

// Get all the posts
$stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC");
$posts = $stmt->fetchAll();

// Numbers for the cards
$total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$published_posts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'Published'")->fetchColumn();
$draft_posts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'Draft'")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

$active = "dashboard";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <h2 class="fw-bold page-title">Dashboard</h2>

            <p class="text-secondary">
                Welcome to Learnify Admin Panel
            </p>

            <div class="d-flex gap-3 mt-4 mb-2 flex-wrap">

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Total Posts</span>
                    <span class="fs-4 fw-bold"><?php echo $total_posts; ?></span>
                </div>

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Published</span>
                    <span class="fs-4 fw-bold"><?php echo $published_posts; ?></span>
                </div>

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Drafts</span>
                    <span class="fs-4 fw-bold"><?php echo $draft_posts; ?></span>
                </div>

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Total Categories</span>
                    <span class="fs-4 fw-bold"><?php echo $total_categories; ?></span>
                </div>

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Total Comments</span>
                    <span class="fs-4 fw-bold"><?php echo $total_comments; ?></span>
                </div>

            </div>


            <!-- Posts Cards -->
            <div class="row mt-4 g-3">

                <?php foreach ($posts as $post) : ?>

                    <?php
                    // Get the name of this post category
                    $cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
                    $cat_stmt->execute([$post['category_id']]);
                    $category = $cat_stmt->fetch();
                    ?>

                    <div class="col-12 col-md-6 col-lg-3">

                        <div class="card post-card h-100">

                            <!-- Post Image -->
                            <?php if ($post['image'] != "") { ?>

                                <img src="../images/<?php echo $post['image']; ?>"
                                     class="card-img-top"
                                     alt="Post Image">

                            <?php } ?>

                            <div class="card-body d-flex flex-column">

                                <h5 class="card-title">
                                    <?php echo $post['title']; ?>
                                </h5>

                                <p class="card-text mb-3">
                                    <?php echo $post['content']; ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="text-secondary" style="font-size: 13px;">
                                        <?php echo $category['name']; ?>
                                    </span>

                                    <?php if ($post['status'] == "Published") { ?>
                                        <span class="badge bg-success">Published</span>
                                    <?php } else { ?>
                                        <span class="badge bg-warning text-dark">Draft</span>
                                    <?php } ?>

                                </div>

                                <div class="mt-auto d-flex gap-3">
                                    <a href="view-post.php?id=<?php echo $post['id']; ?>"
                                       class="btn btn-outline-secondary btn-sm">
                                        View
                                    </a>

                                    <a href="edit-post.php?id=<?php echo $post['id']; ?>"
                                       class="btn btn-outline-success btn-sm">
                                        Update
                                    </a>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

<?php include "includes/footer.php"; ?>
