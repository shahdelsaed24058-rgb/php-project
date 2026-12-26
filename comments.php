<?php

// Database connection
require_once "../includes/db.php";

// Approve, reject or delete a comment
if (isset($_GET['action']) && isset($_GET['id'])) {

    $comment_id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == "approve") {

        $stmt = $pdo->prepare("UPDATE comments SET status = 'Approved' WHERE id = ?");
        $stmt->execute([$comment_id]);

        header("Location: comments.php");
        exit();
    }

    if ($action == "reject") {

        $stmt = $pdo->prepare("UPDATE comments SET status = 'Rejected' WHERE id = ?");
        $stmt->execute([$comment_id]);

        header("Location: comments.php");
        exit();
    }

    if ($action == "delete") {

        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$comment_id]);

        header("Location: comments.php");
        exit();
    }
}

// Get all the comments
$stmt = $pdo->query("SELECT * FROM comments ORDER BY id DESC");
$comments = $stmt->fetchAll();

// Numbers for the cards
$total_comments = count($comments);
$pending_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'Pending'")->fetchColumn();
$approved_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'Approved'")->fetchColumn();
$rejected_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'Rejected'")->fetchColumn();

$active = "comments";

include "includes/header.php";
include "includes/sidebar.php";

?>

        <!-- Main Content -->
        <div class="col-12 col-md-9 col-lg-10 main-content">

            <h2 class="fw-bold page-title">Comments</h2>

            <p class="text-secondary">
                Approve the comments you want to show on the website.
            </p>

            <div class="d-flex gap-3 mt-4 mb-4 flex-wrap">

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Total Comments</span>
                    <span class="fs-4 fw-bold"><?php echo $total_comments; ?></span>
                </div>

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Pending</span>
                    <span class="fs-4 fw-bold"><?php echo $pending_comments; ?></span>
                </div>

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Approved</span>
                    <span class="fs-4 fw-bold"><?php echo $approved_comments; ?></span>
                </div>

                <div class="card post-card px-4 py-3">
                    <span class="text-secondary">Rejected</span>
                    <span class="fs-4 fw-bold"><?php echo $rejected_comments; ?></span>
                </div>

            </div>

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle mb-0">

                            <thead class="table-dark">

                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Comment</th>
                                    <th>Post ID</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($comments as $comment) : ?>

                                    <tr>

                                        <td><?php echo $comment['id']; ?></td>

                                        <td style="min-width: 130px;">
                                            <?php echo $comment['name']; ?>
                                        </td>

                                        <td style="min-width: 250px;">
                                            <div class="short-text"><?php echo $comment['comment']; ?></div>
                                        </td>

                                        <td><?php echo $comment['post_id']; ?></td>

                                        <td>

                                            <?php if ($comment['status'] == 'Approved') { ?>

                                                <span class="badge bg-success">Approved</span>

                                            <?php } elseif ($comment['status'] == 'Rejected') { ?>

                                                <span class="badge bg-danger">Rejected</span>

                                            <?php } else { ?>

                                                <span class="badge bg-warning text-dark">Pending</span>

                                            <?php } ?>

                                        </td>

                                        <td class="text-nowrap">
                                            <?php echo $comment['created_at']; ?>
                                        </td>

                                        <td class="text-nowrap">

                                            <?php if ($comment['status'] != 'Approved') { ?>

                                                <a href="comments.php?action=approve&id=<?php echo $comment['id']; ?>"
                                                   class="btn btn-success btn-sm">
                                                    Approve
                                                </a>

                                            <?php } ?>

                                            <?php if ($comment['status'] != 'Rejected') { ?>

                                                <a href="comments.php?action=reject&id=<?php echo $comment['id']; ?>"
                                                   class="btn btn-warning btn-sm">
                                                    Reject
                                                </a>

                                            <?php } ?>

                                            <a href="comments.php?action=delete&id=<?php echo $comment['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to delete this comment?')">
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

<?php include "includes/footer.php"; ?>
