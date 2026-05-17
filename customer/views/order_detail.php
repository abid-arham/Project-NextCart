<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/OrderModel.php';

$orderId = (int)($_GET['id'] ?? 0);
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
$returnRequests = $model->getReturnRequests($orderId, current_customer_id());
$cancellationRequests = $model->getCancellationRequests($orderId, current_customer_id());

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$allowCancellation = in_array($order['status'], ['pending', 'confirmed', 'processing'], true);
$allowReturn = $order['status'] === 'delivered';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Order #<?= (int)$orderId ?></h1>
        <p>Status: <?= htmlspecialchars($order['status']) ?></p>
        <p>Total: $<?= number_format((float)$order['total_amount'], 2) ?></p>

        <?php if ($msg === 'cancellation_requested'): ?>
            <div class="alert-success">Cancellation request submitted.</div>
        <?php elseif ($msg === 'return_requested'): ?>
            <div class="alert-success">Return request submitted.</div>
        <?php endif; ?>
        <?php if ($error === 'invalid'): ?>
            <div class="alert-danger">Please select a valid item and reason.</div>
        <?php endif; ?>

        <h2>Items</h2>
        <ul>
            <?php foreach ($items as $item): ?>
                <li><?= htmlspecialchars($item['name']) ?> x <?= (int)$item['quantity'] ?> = $<?= number_format((float)$item['unit_price'] * (int)$item['quantity'], 2) ?></li>
            <?php endforeach; ?>
        </ul>

        <?php if ($allowCancellation): ?>
            <h2>Request Cancellation</h2>
            <form method="POST" action="../controllers/OrderRequestController.php" class="form-grid">
                <input type="hidden" name="request_type" value="cancellation">
                <input type="hidden" name="order_id" value="<?= (int)$orderId ?>">
                <label>Item</label>
                <select name="order_item_id" required>
                    <option value="0">Select item</option>
                    <?php foreach ($items as $item): ?>
                        <option value="<?= (int)$item['id'] ?>"><?= htmlspecialchars($item['name']) ?> x <?= (int)$item['quantity'] ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Reason</label>
                <textarea name="reason" rows="3" required></textarea>
                <button type="submit">Submit Cancellation Request</button>
            </form>
        <?php endif; ?>

        <?php if ($allowReturn): ?>
            <h2>Request Return</h2>
            <form method="POST" action="../controllers/OrderRequestController.php" class="form-grid">
                <input type="hidden" name="request_type" value="return">
                <input type="hidden" name="order_id" value="<?= (int)$orderId ?>">
                <label>Item</label>
                <select name="order_item_id" required>
                    <option value="0">Select item</option>
                    <?php foreach ($items as $item): ?>
                        <option value="<?= (int)$item['id'] ?>"><?= htmlspecialchars($item['name']) ?> x <?= (int)$item['quantity'] ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Reason</label>
                <textarea name="reason" rows="3" required></textarea>
                <button type="submit">Submit Return Request</button>
            </form>
        <?php endif; ?>

        <?php if (!empty($cancellationRequests)): ?>
            <h2>Cancellation Requests</h2>
            <ul>
                <?php foreach ($cancellationRequests as $request): ?>
                    <li><?= htmlspecialchars($request['product_name']) ?> - <?= htmlspecialchars($request['status']) ?> (<?= htmlspecialchars($request['created_at']) ?>)</li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if (!empty($returnRequests)): ?>
            <h2>Return Requests</h2>
            <ul>
                <?php foreach ($returnRequests as $request): ?>
                    <li><?= htmlspecialchars($request['product_name']) ?> - <?= htmlspecialchars($request['status']) ?> (<?= htmlspecialchars($request['created_at']) ?>)</li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
