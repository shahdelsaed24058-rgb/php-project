<?php

// Database connection
require_once "../includes/db.php";

// Delete the post
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: manage-posts.php?deleted=1");
    exit();
}

?>
