<?php
include("common.php");
require_customer_login();
$order_id = intval($_GET['order_id'] ?? 0);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Track Order</title>
</head>
<body>
<p><a href="orders.php">Back to Orders</a> | <a href="dashboard.php">Dashboard</a></p>
<h1>Track Order</h1>
<?php if ($order_id <= 0): ?>
    <p>Select an order from your <a href="orders.php">order history</a> to track its status.</p>
<?php else: ?>
    <p>Order ID: <?php echo intval($order_id); ?></p>
    <div id="status">Loading status...</div>
    <script>
        function fetchStatus() {
            fetch('ajax_order_status.php?order_id=' + <?php echo intval($order_id); ?>)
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