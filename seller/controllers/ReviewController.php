<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../models/ReviewModel.php';

$model     = new ReviewModel($conn);
$seller_id = $_SESSION['seller_id'];
$action    = $_GET['action'] ?? 'list';

// LIST
if ($action === 'list') {
    $reviews = $model->getReviewsBySeller($seller_id);
    require_once __DIR__ . '/../views/reviews/list.php';
}

// REPLY
elseif ($action === 'reply' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $review_id = (int)$_POST['review_id'];
    $reply     = trim($_POST['reply']);

    if (!empty($reply)) {
        $model->replyToReview($review_id, $seller_id, $reply);
    }

    header("Location: /git/Project-NextCart/seller/controllers/ReviewController.php?action=list");
    exit;
}