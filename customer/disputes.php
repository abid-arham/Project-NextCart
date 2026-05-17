<?php
include("common.php");
require_customer_login();
$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id'] ?? 0);
    $subject = trim($_POST['subject'] ?? '');
    $messageText = trim($_POST['message'] ?? '');
    if ($order_id <= 0 || $subject === '' || $messageText === '') {
        $message = 'Please complete all dispute fields.';
    } else {
        $stmt = $conn->prepare("INSERT INTO disputes (user_id, order_id, subject, message, status) VALUES (?, ?, ?, ?, 'Open')");
        $stmt->bind_param('iiss', $user_id, $order_id, $subject, $messageText);
        $stmt->execute();
        $message = 'Dispute submitted successfully.';
    }
}

$orders = [];
$ordersStmt = $conn->prepare("SELECT id FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$ordersStmt->bind_param('i', $user_id);
$ordersStmt->execute();
$ordersResult = $ordersStmt->get_result();
while ($row = $ordersResult->fetch_assoc()) {
    $orders[] = $row;
}

$disputes = [];
$disputesStmt = $conn->prepare("SELECT d.*, o.total FROM disputes d JOIN orders o ON d.order_id = o.id WHERE d.user_id = ? ORDER BY d.created_at DESC");
$disputesStmt->bind_param('i', $user_id);
$disputesStmt->execute();
$disputesResult = $disputesStmt->get_result();
while ($row = $disputesResult->fetch_assoc()) {
    $disputes[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Disputes & Resolution</title>
</head>
<body>
<p><a href="dashboard.php">Dashboard</a> | <a href="orders.php">Orders</a></p>
<h1>Disputes & Resolution Status</h1>
<?php if ($message): ?><p style="color:green;"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<h2>Open a New Dispute</h2>
<form method="POST">
    <label>Order</label><br>
    <select name="order_id">
        <option value="0">Select order</option>
        <?php foreach ($orders as $order): ?>
            <option value="<?php echo intval($order['id']); ?>">Order #<?php echo intval($order['id']); ?></option>
        <?php endforeach; ?>
    </select><br><br>
    <label>Subject</label><br>
    <input type="text" name="subject"><br><br>
    <label>Message</label><br>
    <textarea name="message" rows="4" cols="50"></textarea><br><br>
    <button type="submit">Submit Dispute</button>
</form>
<h2>Existing Disputes</h2>
<?php if (empty($disputes)): ?>
    <p>No disputes have been filed yet.</p>
<?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Order</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Raised</th>
                <th>Resolved</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($disputes as $dispute): ?>
                <tr>
                    <td>Order #<?php echo intval($dispute['order_id']); ?></td>
                    <td><?php echo htmlspecialchars($dispute['subject']); ?></td>
                    <td><?php echo htmlspecialchars($dispute['status']); ?></td>
                    <td><?php echo htmlspecialchars($dispute['created_at']); ?></td>
                    <td><?php echo htmlspecialchars($dispute['resolved_at'] ?? 'Pending'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>