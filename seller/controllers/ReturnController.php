<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../models/ReturnModel.php';

$model     = new ReturnModel($conn);
$seller_id = $_SESSION['seller_id'];
$action    = $_GET['action'] ?? 'list';

// LIST
if ($action === 'list') {
    $returns = $model->getReturnsBySeller($seller_id);
    require_once __DIR__ . '/../views/returns/list.php';
}

// APPROVE or REJECT
elseif ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $return_id = (int)$_POST['return_id'];
    $status    = $_POST['status'];

    $allowed = ['approved', 'rejected'];
    if (in_array($status, $allowed)) {
        $model->updateStatus($return_id, $seller_id, $status);
    }

    header("Location: /git/Project-NextCart/seller/controllers/ReturnController.php?action=list");
    exit;
}