<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Detail</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/orders.css">
</head>
<body>

<h2>Order #<?= $order['id'] ?></h2>
<a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=list">Back to Orders</a>

<div style="margin: 10px 0; padding: 10px; border: 1px solid #ccc;">
    <strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
    <strong>Phone:</strong> <?= htmlspecialchars($order['customer_phone']) ?><br>
    <strong>Shipping Address:</strong> <?= htmlspecialchars($order['shipping_address']) ?><br>
    <strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?><br>
    <strong>Order Status:</strong> <?= htmlspecialchars($order['status']) ?><br>
    <strong>Date:</strong> <?= date('d M Y h:i A', strtotime($order['created_at'])) ?>
</div>

<h3>Your Items in This Order</h3>

<?php if (empty($items)): ?>
    <p>No items found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Subtotal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <?php if ($item['primary_image_path']): ?>
                        <img src="/git/Project-NextCart/<?= htmlspecialchars($item['primary_image_path']) ?>"
                             width="50" height="50" style="object-fit:cover;">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>৳<?= number_format($item['unit_price'], 2) ?></td>
                <td>৳<?= number_format($item['quantity'] * $item['unit_price'], 2) ?></td>
                <td>
                    <?php if ($item['item_status'] === 'delivered'): ?>
                        <span style="color: green;">✓ Delivered</span>
                    <?php else: ?>
                        <?= htmlspecialchars($item['item_status']) ?>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>