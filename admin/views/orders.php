<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/OrderModel.php';

$model = new OrderModel($conn);

$status = $_GET['status'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';
$sellerId = (int)($_GET['seller_id'] ?? 0);
$customerRaw = trim($_GET['customer'] ?? '');

$filters = [];
if ($status !== '') {
    $filters['status'] = $status;
}
if ($dateFrom !== '') {
    $filters['date_from'] = $dateFrom;
}
if ($dateTo !== '') {
    $filters['date_to'] = $dateTo;
}
if ($sellerId > 0) {
    $filters['seller_id'] = $sellerId;
}
if ($customerRaw !== '') {
    if (ctype_digit($customerRaw)) {
        $filters['customer_id'] = (int)$customerRaw;
    } else {
        $filters['customer_query'] = $customerRaw;
    }
}

$orders = $model->getOrders($filters);
$sellers = $model->getSellerOptions();

$statuses = [
    'pending',
    'confirmed',
    'processing',
    'shipped',
    'delivered',
    'cancelled',
    'return_requested',
    'returned'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/orders.css">
</head>
<body>
<div class="wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="sellers.php">Sellers</a>
        <a href="categories.php">Categories</a>
        <a href="users.php">Users</a>
        <a href="products.php">Products</a>
        <a href="orders.php" class="active">Orders</a>
        <a href="disputes.php">Disputes</a>
        <a href="coupons.php">Platform Coupons</a>
        <a href="announcements.php">Announcements</a>
        <a href="featured.php">Featured Items</a>
        <a href="reports.php">Reports</a>
        <div class="logout">
            <a href="../../controllers/LogoutController.php">Logout</a>
        </div>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <h1>Orders</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <div class="section">
            <div class="section-header">
                <h3>Filters</h3>
                <span class="hint">Filter by status, date, seller, or customer</span>
            </div>
            <form method="GET" class="filter-grid">
                <select name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $item): ?>
                        <option value="<?= $item ?>" <?= $status === $item ? 'selected' : '' ?>>
                            <?= ucfirst(str_replace('_', ' ', $item)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>">
                <input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>">
                <select name="seller_id">
                    <option value="0">All sellers</option>
                    <?php foreach ($sellers as $seller): ?>
                        <option value="<?= $seller['id'] ?>" <?= $sellerId === (int)$seller['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($seller['shop_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="customer" placeholder="Customer name, email, or ID"
                    value="<?= htmlspecialchars($customerRaw) ?>">
                <button type="submit" class="btn btn-primary">Apply</button>
            </form>
        </div>

        <div class="section">
            <div class="section-header">
                <h3>Orders</h3>
                <span><?= count($orders) ?> found</span>
            </div>
            <table>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Sellers</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="empty-state">No orders found.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td>
                            <div class="cell-stack">
                                <span><?= htmlspecialchars($order['customer_name']) ?></span>
                                <span class="muted"><?= htmlspecialchars($order['customer_email']) ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="cell-stack">
                                <span><?= htmlspecialchars($order['seller_names'] ?? 'N/A') ?></span>
                                <span class="muted"><?= (int)($order['seller_count'] ?? 0) ?> seller(s)</span>
                            </div>
                        </td>
                        <td>BDT <?= number_format((float)$order['total_amount'], 2) ?></td>
                        <td>
                            <span class="badge badge-secondary"><?= ucfirst(str_replace('_', ' ', $order['status'])) ?></span>
                        </td>
                        <td><?= htmlspecialchars($order['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>

        <a href="dashboard.php" class="back-link">Back to Dashboard</a>

    </div>
</div>
</body>
</html>
