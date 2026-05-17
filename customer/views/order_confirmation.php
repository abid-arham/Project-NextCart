<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/OrderModel.php';

$orderId = (int)($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    header('Location: orders.php');
    exit;
}

$model = new OrderModel($conn);
$order = $model->getOrderById($orderId, current_customer_id());
if (!$order) {
    echo 'Order not found.';
    exit;
}

$items = $model->getOrderItems($orderId);
$estimated = 'N/A';
if (!empty($order['estimated_days'])) {
    $estimated = date('Y-m-d', strtotime($order['created_at'] . ' +' . (int)$order['estimated_days'] . ' days'));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Order Confirmation</h1>
        <p>Order ID: <?= (int)$order['id'] ?></p>
        <p>Status: <?= htmlspecialchars($order['status']) ?></p>
        <p>Estimated Delivery: <?= htmlspecialchars($estimated) ?></p>
        <p>Shipping Address: <?= htmlspecialchars($order['shipping_address']) ?></p>

        <h2>Order Items</h2>
        <ul>
            <?php foreach ($items as $item): ?>
                <li><?= htmlspecialchars($item['name']) ?> x <?= (int)$item['quantity'] ?> = $<?= number_format((float)$item['unit_price'] * (int)$item['quantity'], 2) ?></li>
            <?php endforeach; ?>
        </ul>
        <p>Subtotal: $<?= number_format((float)$order['subtotal'], 2) ?></p>
        <p>Discount: $<?= number_format((float)$order['discount_amount'], 2) ?></p>
        <p><strong>Total Paid: $<?= number_format((float)$order['total_amount'], 2) ?></strong></p>
        <p><a href="track_order.php?order_id=<?= (int)$order['id'] ?>">Track this order</a></p>
    </div>
</div>
</body>
</html>
