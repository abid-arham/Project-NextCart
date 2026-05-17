<?php
include("common.php");
require_customer_login();
header('Content-Type: application/json');
$order_id = intval($_GET['order_id'] ?? 0);
if ($order_id <= 0) {
    echo json_encode(['error' => 'Order ID is required.']);
    exit();
}
$stmt = $conn->prepare("SELECT status, created_at FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    echo json_encode(['error' => 'Order not found.']);
    exit();
}

// In a real system, status history would be tracked separately. For this demo, use created_at as last update.
$updatedAt = $order['created_at'];

echo json_encode(['status' => $order['status'], 'updated_at' => $updatedAt]);
exit();