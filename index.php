<?php

// Database connection
require_once "includes/db.php";

// Get the published posts
$stmt = $pdo->query("SELECT * FROM posts WHERE status = 'Published' ORDER BY id DESC");
$posts = $stmt->fetchAll();

// Get all the categories
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Learnify - Student Learning Hub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-md site-navbar" data-bs-theme="dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">Learnify.</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#lessons">Lessons</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#categories">Categories</a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- Hero -->

<section class="hero">

    <div class="container">

        <h1>Learn web development</h1>

        <p>
            Simple lessons about HTML, CSS, Bootstrap, JavaScript and PHP.
        </p>

    </div>

</section>


<!-- Categories -->

<section class="section" id="categories">

    <div class="container">

        <h2 class="mb-3">Categories</h2>

        <div class="d-flex flex-wrap gap-2">

            <?php foreach ($categories as $category) : ?>

                <span class="category-pill">
                    <?php echo $category['name']; ?>
                </span>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- Lessons -->

<section class="section" id="lessons">

    <div class="container">

        <h2 class="mb-3">Lessons</h2>

        <div class="row g-4">

            <?php foreach ($posts as $post) : ?>

                <?php
                
                $cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
                $cat_stmt->execute([$post['category_id']]);
                $category = $cat_stmt->fetch();
                ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card site-card h-100">

                        <?php if ($post['image'] != "") { ?>

                            <img src="images/<?php echo $post['image']; ?>"
                                 alt="<?php echo $post['title']; ?>">

                        <?php } ?>

                        <div class="card-body d-flex flex-column">

                            <span class="badge-category">
                                <?php echo $category['name']; ?>
                            </span>

                            <h3 class="site-card-title">
                                <?php echo $post['title']; ?>
                            </h3>

                            <p class="site-card-text">
                                <?php echo $post['content']; ?>
                            </p>

                            <div class="mt-auto">
                                <a href="post-details.php?id=<?php echo $post['id']; ?>"
                                   class="btn btn-site btn-sm">
                                    Read more
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- Footer -->

<footer class="site-footer">

    <div class="container d-flex flex-wrap justify-content-between gap-2">

        <span>Learnify. Student Learning Hub</span>
        <span>Grade 3 Project - 2026 / 2027</span>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
