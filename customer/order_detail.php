<?php
include("common.php");
require_customer_login();
$user_id = $_SESSION['user_id'];
$order_id = intval($_GET['id'] ?? 0);
if ($order_id <= 0) {
    header('Location: orders.php');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    echo 'Order not found.';
    exit();
}

$itemStmt = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$itemStmt->bind_param('i', $order_id);
$itemStmt->execute();
$itemResult = $itemStmt->get_result();
$items = [];
while ($row = $itemResult->fetch_assoc()) {
    $items[] = $row;
}

$requestStatus = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestType = trim($_POST['request_type'] ?? '');
    $order_item_id = intval($_POST['order_item_id'] ?? 0);
    $reason = trim($_POST['reason'] ?? '');
    if ($requestType && $order_item_id > 0 && $reason) {
        $itemStmt = $conn->prepare("SELECT product_id FROM order_items WHERE id = ? AND order_id = ?");
        $itemStmt->bind_param('ii', $order_item_id, $order_id);
        $itemStmt->execute();
        $itemRow = $itemStmt->get_result()->fetch_assoc();
        if ($itemRow) {
            $stmt = $conn->prepare("INSERT INTO returns (order_id, product_id, user_id, request_type, reason, status) VALUES (?, ?, ?, ?, ?, 'Requested')");
            $stmt->bind_param('iiiss', $order_id, $itemRow['product_id'], $user_id, $requestType, $reason);
            $stmt->execute();
            $requestStatus = 'Your ' . htmlspecialchars($requestType) . ' request has been submitted.';
        }
    }
}

$returnRequests = [];
$returnsStmt = $conn->prepare("SELECT r.*, p.name FROM returns r JOIN products p ON r.product_id = p.id WHERE r.order_id = ? AND r.user_id = ?");
$returnsStmt->bind_param('ii', $order_id, $user_id);
$returnsStmt->execute();
$returnResult = $returnsStmt->get_result();
while ($row = $returnResult->fetch_assoc()) {
    $returnRequests[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
</head>
<body>
<p><a href="orders.php">Back to Orders</a> | <a href="track_order.php?order_id=<?php echo intval($order_id); ?>">Track Order</a></p>
<h1>Order #<?php echo intval($order_id); ?></h1>
<p>Status: <?php echo htmlspecialchars($order['status']); ?></p>
<p>Total: $<?php echo number_format($order['total'], 2); ?></p>
<h2>Items</h2>
<ul>
    <?php foreach ($items as $item): ?>
        <li><?php echo htmlspecialchars($item['name']); ?> x <?php echo intval($item['quantity']); ?> = $<?php echo number_format($item['total_price'], 2); ?></li>
    <?php endforeach; ?>
</ul>
<?php if ($requestStatus): ?><p style="color:green;"><?php echo $requestStatus; ?></p><?php endif; ?>
<?php if (in_array($order['status'], ['Pending', 'Processing'])): ?>
    <h2>Request Cancellation</h2>
    <form method="POST">
        <input type="hidden" name="request_type" value="cancellation">
        <label>Item</label><br>
        <select name="order_item_id">
            <option value="0">Select item</option>
            <?php foreach ($items as $item): ?>
                <option value="<?php echo intval($item['id']); ?>"><?php echo htmlspecialchars($item['name']); ?> x <?php echo intval($item['quantity']); ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Reason</label><br>
        <textarea name="reason" rows="3" cols="40"></textarea><br>
        <button type="submit">Submit Cancellation Request</button>
    </form>
<?php endif; ?>
<?php if ($order['status'] === 'Delivered'): ?>
    <h2>Request Return</h2>
    <form method="POST">
        <input type="hidden" name="request_type" value="return">
        <label>Item</label><br>
        <select name="order_item_id">
            <option value="0">Select item</option>
            <?php foreach ($items as $item): ?>
                <option value="<?php echo intval($item['id']); ?>"><?php echo htmlspecialchars($item['name']); ?> x <?php echo intval($item['quantity']); ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Reason</label><br>
        <textarea name="reason" rows="3" cols="40"></textarea><br>
        <button type="submit">Submit Return Request</button>
    </form>
<?php endif; ?>
<?php if (!empty($returnRequests)): ?>
    <h2>Existing Requests</h2>
    <ul>
        <?php foreach ($returnRequests as $request): ?>
            <li><?php echo htmlspecialchars($request['request_type']); ?> - <?php echo htmlspecialchars($request['status']); ?> (<?php echo htmlspecialchars($request['requested_at']); ?>)</li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</body>
</html>