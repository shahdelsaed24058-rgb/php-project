<?php

// Database connection
require_once "../includes/db.php";

// Get all the posts
$stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC");
$posts = $stmt->fetchAll();

$active = "posts";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h2 class="fw-bold page-title mb-0">Manage Posts</h2>

                <a href="add-post.php" class="btn btn-success">
                    Add New Post
                </a>

            </div>

            <?php if (isset($_GET['deleted'])) { ?>

                <div class="alert alert-success">
                    Post deleted successfully.
                </div>

            <?php } ?>

            <?php if (isset($_GET['updated'])) { ?>

                <div class="alert alert-success">
                    Post updated successfully.
                </div>

            <?php } ?>


            <!-- Desktop and Tablet Table -->

            <div class="d-none d-md-block">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover align-middle mb-0">

                                <thead class="table-dark">

                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach ($posts as $post) : ?>

                                        <?php
                                        // Get the name of this post category
                                        $cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
                                        $cat_stmt->execute([$post['category_id']]);
                                        $category = $cat_stmt->fetch();
                                        ?>

                                        <tr>

                                            <td><?php echo $post['id']; ?></td>

                                            <td>
                                                <?php if ($post['image'] != "") { ?>
                                                    <img src="../images/<?php echo $post['image']; ?>"
                                                         width="70"
                                                         height="60"
                                                         style="object-fit: cover;"
                                                         alt="Post Image">
                                                <?php } ?>
                                            </td>

                                            <td style="min-width: 180px;">
                                                <?php echo $post['title']; ?>
                                            </td>

                                            <td style="min-width: 250px;">
                                                <div class="short-text"><?php echo $post['content']; ?></div>
                                            </td>

                                            <td>
                                                <?php echo $category['name']; ?>
                                            </td>

                                            <td>

                                                <?php if ($post['status'] == 'Published') { ?>

                                                    <span class="badge bg-success">
                                                        Published
                                                    </span>

                                                <?php } else { ?>

                                                    <span class="badge bg-warning text-dark">
                                                        Draft
                                                    </span>

                                                <?php } ?>

                                            </td>

                                            <td class="text-nowrap">

                                                <a href="view-post.php?id=<?php echo $post['id']; ?>"
                                                   class="btn btn-outline-secondary btn-sm">
                                                    View
                                                </a>

                                                <a href="edit-post.php?id=<?php echo $post['id']; ?>"
                                                   class="btn btn-outline-success btn-sm">
                                                    Update
                                                </a>

                                                <a href="delete-post.php?id=<?php echo $post['id']; ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to delete this post?')">
                                                    Delete
                                                </a>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Mobile Cards -->

            <div class="d-md-none">

                <?php foreach ($posts as $post) : ?>

                    <?php
                    // Get the name of this post category
                    $cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
                    $cat_stmt->execute([$post['category_id']]);
                    $category = $cat_stmt->fetch();
                    ?>

                    <div class="card post-card shadow-sm mb-4">

                        <div class="card-body">

                            <?php if ($post['image'] != "") { ?>
                                <img src="../images/<?php echo $post['image']; ?>"
                                     class="img-fluid rounded mb-3"
                                     alt="Post Image">
                            <?php } ?>

                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                                <h5 class="fw-bold mb-0">
                                    <?php echo $post['title']; ?>
                                </h5>

                                <?php if ($post['status'] == 'Published') { ?>

                                    <span class="badge bg-success">
                                        Published
                                    </span>

                                <?php } else { ?>

                                    <span class="badge bg-warning text-dark">
                                        Draft
                                    </span>

                                <?php } ?>

                            </div>

                            <p class="post-content short-text">
                                <?php echo $post['content']; ?>
                            </p>

                            <hr>

                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <span class="text-secondary">Post ID: <?php echo $post['id']; ?></span>
                                <span class="text-secondary"><?php echo $category['name']; ?></span>
                            </div>

                            <div class="d-flex gap-2 mt-3">

                                <a href="view-post.php?id=<?php echo $post['id']; ?>"
                                   class="btn btn-outline-secondary btn-sm w-100">
                                    View
                                </a>

                                <a href="edit-post.php?id=<?php echo $post['id']; ?>"
                                   class="btn btn-outline-success btn-sm w-100">
                                    Update
                                </a>

                                <a href="delete-post.php?id=<?php echo $post['id']; ?>"
                                   class="btn btn-danger btn-sm w-100"
                                   onclick="return confirm('Are you sure you want to delete this post?')">
                                    Delete
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

<?php include "includes/footer.php"; ?>
