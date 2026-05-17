<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();

$orderId = (int)($_GET['order_id'] ?? 0);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Track Order</h1>
        <?php if ($orderId <= 0): ?>
            <p>Select an order from your <a href="orders.php">order history</a> to track its status.</p>
        <?php else: ?>
            <p>Order ID: <?= (int)$orderId ?></p>
            <div id="status">Loading status...</div>
        <?php endif; ?>
    </div>
</div>

<?php if ($orderId > 0): ?>
<script>
function fetchStatus() {
    fetch('../controllers/OrderStatusController.php?order_id=' + <?= (int)$orderId ?>)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                document.getElementById('status').textContent = data.error;
                return;
            }
            document.getElementById('status').innerHTML = '<p><strong>Status:</strong> ' + data.status + '</p>' +
                '<p>Last updated: ' + data.updated_at + '</p>';
        })
        .catch(() => document.getElementById('status').textContent = 'Unable to fetch order status.');
}

fetchStatus();
setInterval(fetchStatus, 5000);
</script>
<?php endif; ?>
</body>
</html>
