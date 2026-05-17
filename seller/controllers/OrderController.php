<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../models/OrderModel.php';

$orderModel = new OrderModel($conn);
$seller_id  = $_SESSION['seller_id'];
$action     = $_GET['action'] ?? 'list';

// CONFIRM ITEM
if ($action === 'confirm' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = (int)($_POST['item_id'] ?? 0);

    if (!$item_id) {
        $_SESSION['error'] = "Invalid request.";
        header("Location: /git/Project-NextCart/seller/views/orders/list.php");
        exit;
    }

    $ok = $orderModel->confirmItem($item_id, $seller_id);
    $_SESSION[$ok ? 'success' : 'error'] = $ok
        ? "Order item confirmed successfully."
        : "Could not confirm item. It may already be confirmed.";

    header("Location: /git/Project-NextCart/seller/views/orders/list.php");
    exit;
}

// MARK AS SHIPPED
if ($action === 'ship' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = (int)($_POST['item_id'] ?? 0);

    if (!$item_id) {
        $_SESSION['error'] = "Invalid request.";
        header("Location: /git/Project-NextCart/seller/views/orders/list.php");
        exit;
    }

    $ok = $orderModel->markShipped($item_id, $seller_id);
    $_SESSION[$ok ? 'success' : 'error'] = $ok
        ? "Order marked as shipped."
        : "Could not mark as shipped. Item must be confirmed first.";

    header("Location: /git/Project-NextCart/seller/views/orders/list.php");
    exit;
}

// MARK AS DELIVERED
if ($action === 'deliver' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = (int)($_POST['item_id'] ?? 0);

    if (!$item_id) {
        $_SESSION['error'] = "Invalid request.";
        header("Location: /git/Project-NextCart/seller/controllers/OrderController.php?action=list");
        exit;
    }

    $ok = $orderModel->markDelivered($item_id, $seller_id);
    $_SESSION[$ok ? 'success' : 'error'] = $ok
        ? "Order marked as delivered."
        : "Could not mark as delivered. Item must be shipped first.";

    header("Location: /git/Project-NextCart/seller/controllers/OrderController.php?action=list");
    exit;
}

// UPDATE ITEM STATUS (from detail page)
if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id  = (int)($_POST['item_id'] ?? 0);
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status   = $_POST['status'] ?? '';

    $allowed = ['confirmed', 'shipped', 'delivered'];
    if ($item_id && in_array($status, $allowed)) {
        $orderModel->updateItemStatus($item_id, $seller_id, $status);
    }

    header("Location: /git/Project-NextCart/seller/controllers/OrderController.php?action=detail&id=" . $order_id);
    exit;
}

// DETAIL
if ($action === 'detail') {
    $order_id = (int)($_GET['id'] ?? 0);
    $order    = $orderModel->getOrderDetail($order_id, $seller_id);
    $items    = $orderModel->getOrderItems($order_id, $seller_id);

    if (!$order) {
        header("Location: /git/Project-NextCart/seller/controllers/OrderController.php?action=list");
        exit;
    }

    require_once __DIR__ . '/../views/orders/detail.php';
    exit;
}

// LIST (default)
$status_filter = $_GET['status'] ?? 'all';
$orders        = $orderModel->getOrdersBySeller($seller_id, $status_filter);
$status_counts = $orderModel->getStatusCounts($seller_id);

require_once __DIR__ . '/../views/orders/list.php';