<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php"); exit;
}
require_once '../../shared/db.php';
require_once '../models/SellerModel.php';

$model   = new SellerModel($conn);
$sellers = $model->getAllSellers();
$msg     = $_GET['msg']    ?? '';
$error   = $_GET['error']  ?? '';
$filter  = $_GET['filter'] ?? 'all';

if ($filter === 'pending')  $sellers = array_filter($sellers, fn($s) => !$s['is_approved']);
if ($filter === 'approved') $sellers = array_filter($sellers, fn($s) =>  $s['is_approved']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Management</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/sellers.css">
</head>
<body>
<div class="wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="sellers.php" class="active">Sellers</a>
        <a href="categories.php">Categories</a>
        <a href="users.php">Users</a>
        <a href="products.php">Products</a>
        <a href="orders.php">Orders</a>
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
            <h1>Seller Management</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success">Action successful: <?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        <?php if ($error === 'reason_required'): ?>
            <div class="alert-danger">Rejection reason is required.</div>
        <?php endif; ?>

        <!-- Filter tabs -->
        <div class="filter-tabs">
            <a href="?filter=all"      class="filter-tab <?= $filter === 'all'      ? 'active' : '' ?>">All Sellers</a>
            <a href="?filter=pending"  class="filter-tab <?= $filter === 'pending'  ? 'active' : '' ?>">Pending Approval</a>
            <a href="?filter=approved" class="filter-tab <?= $filter === 'approved' ? 'active' : '' ?>">Approved</a>
        </div>

        <!-- Seller table -->
        <div class="section">
            <div class="section-header">
                <h3>
                    <?php
                    if ($filter === 'pending')  echo 'Pending Sellers';
                    elseif ($filter === 'approved') echo 'Approved Sellers';
                    else echo 'All Sellers';
                    ?>
                </h3>
                <span style="font-size:13px; color:#888;"><?= count($sellers) ?> found</span>
            </div>

            <?php if (empty($sellers)): ?>
                <div class="empty-state">No sellers found.</div>
            <?php else: ?>
            <table>
                <tr>
                    <th>Shop</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Commission</th>
                    <th>Status</th>
                    <th>Decision</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($sellers as $s): ?>
                <tr>
                    <!-- Shop info -->
                    <td>
                        <div class="seller-info">
                            <span class="seller-shop"><?= htmlspecialchars($s['shop_name']) ?></span>
                            <span class="seller-owner"><?= htmlspecialchars($s['name']) ?></span>
                        </div>
                    </td>

                    <!-- Contact -->
                    <td>
                        <div class="seller-contact">
                            <span><?= htmlspecialchars($s['email']) ?></span>
                            <span><?= htmlspecialchars($s['phone']) ?></span>
                        </div>
                    </td>

                    <!-- Address -->
                    <td><?= htmlspecialchars($s['address'] ?? '—') ?></td>

                    <!-- Commission -->
                    <td>
                        <form method="POST" action="../controllers/SellerController.php" class="commission-form">
                            <input type="hidden" name="action" value="commission">
                            <input type="hidden" name="seller_id" value="<?= $s['id'] ?>">
                            <input type="number" name="rate" value="<?= $s['commission_rate'] ?>"
                                   min="0" max="100" step="0.01">
                            <button type="submit" class="btn btn-sm btn-primary">Set</button>
                        </form>
                    </td>

                    <!-- Status -->
                    <td>
                        <?php if (!$s['is_approved']): ?>
                            <?php if (!empty($s['rejected_at'])): ?>
                                <span class="badge status-rejected">Rejected</span>
                            <?php else: ?>
                                <span class="badge status-pending">Pending</span>
                            <?php endif; ?>
                        <?php elseif ($s['is_active']): ?>
                            <span class="badge status-active">Active</span>
                        <?php else: ?>
                            <span class="badge status-suspended">Suspended</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if (!empty($s['rejection_reason'])): ?>
                            <span class="decision-text"><?= htmlspecialchars($s['rejection_reason']) ?></span>
                        <?php else: ?>
                            <span class="decision-muted">-</span>
                        <?php endif; ?>
                    </td>

                    <!-- Actions -->
                    <td>
                        <div class="action-buttons">
                        <?php if (!$s['is_approved']): ?>
                            <!-- Approve -->
                            <form method="POST" action="../controllers/SellerController.php">
                                <input type="hidden" name="action" value="approve">
                                <input type="hidden" name="seller_id" value="<?= $s['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">Approve</button>
                            </form>
                            <!-- Reject -->
                            <form method="POST" action="../controllers/SellerController.php">
                                <input type="hidden" name="action" value="reject">
                                <input type="hidden" name="seller_id" value="<?= $s['id'] ?>">
                                <input type="hidden" name="reason" value="">
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirmReject(this)">Reject</button>
                            </form>
                        <?php else: ?>
                            <?php if ($s['is_active']): ?>
                            <!-- Suspend -->
                            <form method="POST" action="../controllers/SellerController.php">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="user_id" value="<?= $s['user_id'] ?>">
                                <input type="hidden" name="status" value="0">
                                <button type="submit" class="btn btn-sm btn-warning"
                                    onclick="return confirm('Suspend this seller?')">Suspend</button>
                            </form>
                            <?php else: ?>
                            <!-- Reactivate -->
                            <form method="POST" action="../controllers/SellerController.php">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="user_id" value="<?= $s['user_id'] ?>">
                                <input type="hidden" name="status" value="1">
                                <button type="submit" class="btn btn-sm btn-success">Reactivate</button>
                            </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </div>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

    </div>
</div>
</body>
</html>

<script>
function confirmReject(button) {
    const form = button.closest('form');
    if (!form) {
        return false;
    }

    const reason = prompt('Enter rejection reason');
    if (!reason) {
        return false;
    }

    const reasonInput = form.querySelector('input[name="reason"]');
    if (reasonInput) {
        reasonInput.value = reason;
    }

    return confirm('Reject this seller?');
}
</script>