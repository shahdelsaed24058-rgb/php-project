<?php

// Database connection
require_once "includes/db.php";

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

// Add a new comment
$message = "";

if (isset($_POST['add_comment'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);

    if ($name == "" || $email == "" || $comment == "") {

        $message = "Please fill all the fields.";

    } else {

        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $name, $email, $comment]);

        $message = "Thank you! Your comment will appear after the admin approves it.";
    }
}

// Get the approved comments of this post
$stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'Approved' ORDER BY id DESC");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $post['title']; ?> - Learnify</title>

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
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#lessons">Lessons</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#categories">Categories</a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <a href="index.php" class="back-link">
                &larr; Back to lessons
            </a>

            <span class="badge-category d-block mt-4" style="width: fit-content;">
                <?php echo $category['name']; ?>
            </span>

            <h1 class="post-title mt-2">
                <?php echo $post['title']; ?>
            </h1>

            <p class="post-meta">
                Published on <?php echo $post['created_at']; ?>
            </p>

            <?php if ($post['image'] != "") { ?>

                <img src="images/<?php echo $post['image']; ?>"
                     class="post-cover my-4"
                     alt="<?php echo $post['title']; ?>">

            <?php } ?>

            <div class="post-body mt-3">
                <?php echo $post['content']; ?>
            </div>

            <a href="index.php" class="btn btn-site mt-4">
                Back to Home
            </a>

            <hr class="my-5">


            <!-- Comments -->

            <h3 class="mb-3">Comments</h3>

            <?php if ($message != "") { ?>

                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>

            <?php } ?>

            <div class="card site-card mb-4">

                <div class="card-body">

                    <form method="POST">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control"
                                       placeholder="Your name" required>
                            </div>

                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control"
                                       placeholder="Your email" required>
                            </div>

                            <div class="col-12">
                                <textarea name="comment" class="form-control" rows="4"
                                          placeholder="Write your comment" required></textarea>
                            </div>

                        </div>

                        <button type="submit" name="add_comment" class="btn btn-site mt-3">
                            Post comment
                        </button>

                    </form>

                </div>

            </div>

            <?php if (count($comments) == 0) { ?>

                <p class="post-meta">No comments yet. Be the first one.</p>

            <?php } ?>

            <?php foreach ($comments as $comment) : ?>

                <div class="card site-card mb-3">

                    <div class="card-body">

                        <strong><?php echo $comment['name']; ?></strong>

                        <span class="post-meta ms-2">
                            <?php echo $comment['created_at']; ?>
                        </span>

                        <p class="post-content mt-2 mb-0">
                            <?php echo nl2br($comment['comment']); ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>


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
