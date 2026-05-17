<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/DisputeModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

$customerId = current_customer_id();
$disputeModel = new DisputeModel($conn);
$orderModel = new OrderModel($conn);

$orderItems = $orderModel->getCustomerOrderItems($customerId);
$disputes = $disputeModel->getDisputes($customerId);

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disputes</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Disputes & Resolution Status</h1>
        <?php if ($msg === 'created'): ?><div class="alert-success">Dispute submitted successfully.</div><?php endif; ?>
        <?php if ($error === 'invalid'): ?><div class="alert-danger">Please complete all dispute fields.</div><?php endif; ?>
        <?php if ($error === 'failed'): ?><div class="alert-danger">Unable to create dispute. Try again.</div><?php endif; ?>

        <h2>Open a New Dispute</h2>
        <form method="POST" action="../controllers/DisputeController.php" class="form-grid">
            <label>Order Item</label>
            <select name="order_item_id" required>
                <option value="0">Select order item</option>
                <?php foreach ($orderItems as $item): ?>
                    <option value="<?= (int)$item['order_item_id'] ?>" data-order="<?= (int)$item['order_id'] ?>">
                        Order #<?= (int)$item['order_id'] ?> - <?= htmlspecialchars($item['product_name']) ?> (<?= htmlspecialchars($item['shop_name']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="hidden" name="order_id" id="order_id" value="0">
            <label>Subject</label>
            <input type="text" name="subject" placeholder="Optional subject">
            <label>Message</label>
            <textarea name="message" rows="4" required></textarea>
            <button type="submit">Submit Dispute</button>
        </form>
    </div>

    <div class="card">
        <h2>Existing Disputes</h2>
        <?php if (empty($disputes)): ?>
            <p>No disputes have been filed yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Shop</th>
                        <th>Status</th>
                        <th>Raised</th>
                        <th>Resolution Note</th>
                        <th>Resolved</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($disputes as $dispute): ?>
                        <tr>
                            <td>#<?= (int)$dispute['order_id'] ?></td>
                            <td><?= htmlspecialchars($dispute['shop_name']) ?></td>
                            <td><?= htmlspecialchars($dispute['status']) ?></td>
                            <td><?= htmlspecialchars($dispute['created_at']) ?></td>
                            <td><?= htmlspecialchars($dispute['admin_note'] ?? 'Pending') ?></td>
                            <td><?= htmlspecialchars($dispute['resolved_at'] ?? 'Pending') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<script>
const orderSelect = document.querySelector('select[name="order_item_id"]');
const orderIdInput = document.getElementById('order_id');
if (orderSelect) {
    orderSelect.addEventListener('change', function () {
        const selected = orderSelect.options[orderSelect.selectedIndex];
        orderIdInput.value = selected ? selected.getAttribute('data-order') || '0' : '0';
    });
}
</script>
</body>
</html>
