<?php
include("common.php");
require_customer_login();
$order_id = intval($_SESSION['last_order_id'] ?? 0);
if ($order_id <= 0) {
    header('Location: orders.php');
    exit();
}

$stmt = $conn->prepare("SELECT o.*, a.label AS address_label, a.address_line1, a.address_line2, a.city, a.state, a.country, a.zip FROM orders o LEFT JOIN addresses a ON o.address_id = a.id WHERE o.id = ? AND o.user_id = ?");
$stmt->bind_param('ii', $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    echo 'Order not found.';
    exit();
}

$items = [];
$itemStmt = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$itemStmt->bind_param('i', $order_id);
$itemStmt->execute();
$itemResult = $itemStmt->get_result();
while ($row = $itemResult->fetch_assoc()) {
    $items[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>
<body>
<p><a href="orders.php">My Orders</a> | <a href="dashboard.php">Dashboard</a></p>
<h1>Order Confirmation</h1>
<p>Order ID: <?php echo intval($order['id']); ?></p>
<p>Status: <?php echo htmlspecialchars($order['status']); ?></p>
<p>Estimated Delivery: <?php echo htmlspecialchars($order['estimated_delivery']); ?></p>
<p>Shipping Address: <?php
    if (!empty($order['address_line1'])) {
        echo htmlspecialchars(trim(($order['address_label'] ?? '') . ', ' . $order['address_line1'] . (!empty($order['address_line2']) ? ', ' . $order['address_line2'] : '') . ', ' . $order['city'] . ', ' . $order['state'] . ', ' . $order['country'] . ' ' . $order['zip']));
    } else {
        echo 'Address information not available';
    }
?></p>
<h2>Order Items</h2>
<ul>
    <?php foreach ($items as $item): ?>
        <li><?php echo htmlspecialchars($item['name']); ?> x <?php echo intval($item['quantity']); ?> = $<?php echo number_format($item['total_price'], 2); ?></li>
    <?php endforeach; ?>
</ul>
<p>Subtotal: $<?php echo number_format($order['subtotal'], 2); ?></p>
<p>Discount: $<?php echo number_format($order['discount'], 2); ?></p>
<p><strong>Total Paid: $<?php echo number_format($order['total'], 2); ?></strong></p>
<p><a href="track_order.php?order_id=<?php echo intval($order['id']); ?>">Track this order</a></p>
</body>
</html>