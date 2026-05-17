<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Incoming Orders</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/orders.css">
</head>
<body>

<h2>Incoming Orders</h2>
<a href="/git/Project-NextCart/seller/views/dashboard.php">Dashboard</a>

<div style="margin: 10px 0;">
    Filter by status:
    <a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=list">All</a> |
    <a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=list&status=pending">Pending</a> |
    <a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=list&status=confirmed">Confirmed</a> |
    <a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=list&status=shipped">Shipped</a> |
    <a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=list&status=delivered">Delivered</a>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <p style="color: green;"><?= $_SESSION['success'] ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <p style="color: red;"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <p>No orders found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Product</th>
                <th>Customer</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Item Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= $order['order_id'] ?></td>
                <td><?= htmlspecialchars($order['product_name']) ?></td>
                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                <td><?= $order['quantity'] ?></td>
                <td>৳<?= number_format($order['unit_price'], 2) ?></td>
                <td><?= htmlspecialchars($order['item_status']) ?></td>
                <td><?= date('d M Y', strtotime($order['order_date'])) ?></td>
                <td>
                    <?php if ($order['item_status'] === 'pending'): ?>
                        <form method="POST"
                              action="/git/Project-NextCart/seller/controllers/OrderController.php?action=confirm">
                            <input type="hidden" name="item_id" value="<?= $order['item_id'] ?>">
                            <button type="submit">Confirm</button>
                        </form>
                    <?php elseif ($order['item_status'] === 'confirmed'): ?>
                        <form method="POST"
                              action="/git/Project-NextCart/seller/controllers/OrderController.php?action=ship">
                            <input type="hidden" name="item_id" value="<?= $order['item_id'] ?>">
                            <button type="submit">Mark as Shipped</button>
                        </form>
                    <?php elseif ($order['item_status'] === 'shipped'): ?>
                        <form method="POST"
                              action="/git/Project-NextCart/seller/controllers/OrderController.php?action=deliver">
                            <input type="hidden" name="item_id" value="<?= $order['item_id'] ?>">
                            <button type="submit">Mark as Delivered</button>
                        </form>
                    <?php else: ?>
                        <span style="color: green;">✓ Delivered</span> |
                        <a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=detail&id=<?= $order['order_id'] ?>">
                            View Detail
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>