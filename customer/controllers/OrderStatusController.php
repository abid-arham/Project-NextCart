<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();

header('Content-Type: application/json');

$orderId = (int)($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    echo json_encode(['error' => 'Order ID is required.']);
    exit;
}

$stmt = $conn->prepare(
    "SELECT status, created_at FROM orders WHERE id = ? AND customer_id = ?"
);
if (!$stmt) {
    echo json_encode(['error' => 'Unable to fetch order status.']);
    exit;
}
$stmt->bind_param('ii', $orderId, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    echo json_encode(['error' => 'Order not found.']);
    exit;
}

$updatedAt = $order['created_at'];

echo json_encode(['status' => $order['status'], 'updated_at' => $updatedAt]);
exit;
