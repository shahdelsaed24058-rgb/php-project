<?php

// Database connection
require_once "../includes/db.php";

// Get all the categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll();

$active = "categories";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h2 class="fw-bold page-title mb-0">All Categories</h2>

                <a href="add-category.php" class="btn btn-success">
                    Add New Category
                </a>

            </div>

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle mb-0">

                            <thead class="table-dark">

                                <tr>
                                    <th>ID</th>
                                    <th>Category Name</th>
                                    <th>Created At</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($categories as $category) : ?>

                                    <tr>

                                        <td><?php echo $category['id']; ?></td>

                                        <td><?php echo $category['name']; ?></td>

                                        <td><?php echo $category['created_at']; ?></td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

<?php include "includes/footer.php"; ?>
