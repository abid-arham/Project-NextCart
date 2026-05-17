<?php
include("common.php");
require_customer_login();
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param('i', $user_id);
stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order History</title>
    <link rel="stylesheet" href="../public/css/customer.css">
<link rel="stylesheet" href="../public/css/customer-orders.css">
</head>
<body>
<p><a href="dashboard.php">Dashboard</a> | <a href="cart.php">Cart</a> | <a href="wishlist.php">Wishlist</a></p>
<h1>Order History</h1>
<?php if ($result->num_rows === 0): ?>
    <p>You have no orders yet.</p>
<?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Status</th>
                <th>Total</th>
                <th>Placed On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($order = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo intval($order['id']); ?></td>
                <td><span class="badge badge-<?= strtolower($order['status']) ?>"><?= ucfirst(htmlspecialchars($order['status'])) ?></span></td>
                <td>$<?php echo number_format($order['total'], 2); ?></td>
                <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                <td class="order-row-actions">
    <a href="order_detail.php?id=<?= (int)$order['id'] ?>" class="btn btn-sm btn-primary">Details</a>
    <a href="track_order.php?order_id=<?= (int)$order['id'] ?>" class="btn btn-sm btn-secondary">Track</a>
</td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>