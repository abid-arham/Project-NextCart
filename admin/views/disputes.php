<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/DisputeModel.php';

$model = new DisputeModel($conn);

$status = $_GET['status'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';
$sellerId = (int)($_GET['seller_id'] ?? 0);
$orderId = (int)($_GET['order_id'] ?? 0);
$search = trim($_GET['search'] ?? '');
$viewId = (int)($_GET['view_id'] ?? 0);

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
if ($orderId > 0) {
    $filters['order_id'] = $orderId;
}
if ($search !== '') {
    $filters['search'] = $search;
}

$disputes = $model->getDisputes($filters);
$viewDispute = $viewId > 0 ? $model->getDisputeById($viewId) : null;

$sellerOptions = [];
$sellerResult = $conn->query("SELECT id, shop_name FROM sellers ORDER BY shop_name");
if ($sellerResult) {
    $sellerOptions = $sellerResult->fetch_all(MYSQLI_ASSOC);
}

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$filterParams = [];
if ($status !== '') $filterParams['status'] = $status;
if ($dateFrom !== '') $filterParams['date_from'] = $dateFrom;
if ($dateTo !== '') $filterParams['date_to'] = $dateTo;
if ($sellerId > 0) $filterParams['seller_id'] = $sellerId;
if ($orderId > 0) $filterParams['order_id'] = $orderId;
if ($search !== '') $filterParams['search'] = $search;
$filterQuery = http_build_query($filterParams);
$filterSuffix = $filterQuery !== '' ? ('&' . $filterQuery) : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispute Management</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/disputes.css">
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
        <a href="orders.php">Orders</a>
        <a href="disputes.php" class="active">Disputes</a>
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
            <h1>Disputes</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success">
                <?= $msg === 'resolved' ? 'Dispute resolved.' : 'Note saved.' ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-danger">Invalid dispute selection.</div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Filters</h3>
                <span class="hint">Search by customer, seller, or order</span>
            </div>
            <form method="GET" class="filter-grid">
                <select name="status">
                    <option value="">All statuses</option>
                    <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open</option>
                    <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                </select>
                <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>">
                <input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>">
                <select name="seller_id">
                    <option value="0">All sellers</option>
                    <?php foreach ($sellerOptions as $seller): ?>
                        <option value="<?= $seller['id'] ?>" <?= $sellerId === (int)$seller['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($seller['shop_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="order_id" placeholder="Order ID"
                    value="<?= $orderId > 0 ? $orderId : '' ?>">
                <input type="text" name="search" placeholder="Customer or seller"
                    value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">Apply</button>
            </form>
        </div>

        <?php if ($viewDispute): ?>
            <div class="section dispute-detail">
                <div class="section-header">
                    <h3>Dispute #<?= $viewDispute['id'] ?></h3>
                    <a href="disputes.php<?= $filterQuery ? '?' . $filterQuery : '' ?>">Clear</a>
                </div>
                <div class="detail-grid">
                    <div><strong>Order:</strong> #<?= $viewDispute['order_id'] ?></div>
                    <div><strong>Status:</strong> <?= ucfirst($viewDispute['status']) ?></div>
                    <div><strong>Customer:</strong> <?= htmlspecialchars($viewDispute['customer_name']) ?></div>
                    <div><strong>Email:</strong> <?= htmlspecialchars($viewDispute['customer_email']) ?></div>
                    <div><strong>Shop:</strong> <?= htmlspecialchars($viewDispute['shop_name']) ?></div>
                    <div><strong>Created:</strong> <?= htmlspecialchars($viewDispute['created_at']) ?></div>
                    <div><strong>Resolved:</strong> <?= htmlspecialchars($viewDispute['resolved_at'] ?? 'N/A') ?></div>
                </div>
                <div class="detail-block">
                    <strong>Description</strong>
                    <p><?= nl2br(htmlspecialchars($viewDispute['description'])) ?></p>
                </div>
                <form method="POST" action="../controllers/DisputeController.php" class="note-form">
                    <input type="hidden" name="dispute_id" value="<?= $viewDispute['id'] ?>">
                    <label for="admin_note">Resolution note</label>
                    <textarea name="admin_note" id="admin_note" placeholder="Add internal resolution note..."><?= htmlspecialchars($viewDispute['admin_note'] ?? '') ?></textarea>
                    <div class="note-actions">
                        <button type="submit" name="action" value="note" class="btn btn-secondary">Save Note</button>
                        <button type="submit" name="action" value="resolve" class="btn btn-success"
                            onclick="return confirm('Mark this dispute as resolved?')">Resolve</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Dispute List</h3>
                <span><?= count($disputes) ?> found</span>
            </div>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Shop</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
                <?php if (empty($disputes)): ?>
                    <tr><td colspan="7" class="empty-state">No disputes found.</td></tr>
                <?php else: ?>
                    <?php foreach ($disputes as $dispute): ?>
                    <tr>
                        <td>#<?= $dispute['id'] ?></td>
                        <td>#<?= $dispute['order_id'] ?></td>
                        <td>
                            <div class="cell-stack">
                                <span><?= htmlspecialchars($dispute['customer_name']) ?></span>
                                <span class="muted"><?= htmlspecialchars($dispute['customer_email']) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($dispute['shop_name']) ?></td>
                        <td>
                            <span class="badge <?= $dispute['status'] === 'open' ? 'badge-danger' : 'badge-success' ?>">
                                <?= ucfirst($dispute['status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($dispute['created_at']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-secondary" href="disputes.php?view_id=<?= $dispute['id'] ?><?= $filterSuffix ?>">View</a>
                        </td>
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
