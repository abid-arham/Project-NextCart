<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/CouponModel.php';

$model = new CouponModel($conn);
$active = $_GET['active'] ?? '';
$coupons = $model->getAll($active);

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Coupons</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/coupons.css">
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
        <a href="disputes.php">Disputes</a>
        <a href="coupons.php" class="active">Platform Coupons</a>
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
            <h1>Platform Coupons</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success">Action completed.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-danger">Invalid coupon data.</div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Create Coupon</h3>
                <span class="hint">Create platform-wide discount campaigns</span>
            </div>
            <form method="POST" action="../controllers/CouponController.php" class="inline-form">
                <input type="hidden" name="action" value="add">
                <input type="text" name="code" placeholder="CODE" required>
                <input type="number" name="discount_pct" placeholder="Discount %" step="0.01" min="0" required>
                <input type="number" name="max_uses" placeholder="Max uses" min="1" value="1" required>
                <input type="date" name="valid_until" required>
                <label class="checkbox">
                    <input type="checkbox" name="is_active" checked> Active
                </label>
                <button type="submit" class="btn btn-primary">Add Coupon</button>
            </form>
        </div>

        <div class="section">
            <div class="section-header">
                <h3>Coupons</h3>
                <span><?= count($coupons) ?> found</span>
            </div>
            <table>
                <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Uses</th>
                    <th>Valid Until</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php if (empty($coupons)): ?>
                    <tr><td colspan="6" class="empty-state">No coupons found.</td></tr>
                <?php else: ?>
                    <?php foreach ($coupons as $coupon): ?>
                    <tr>
                        <td><?= htmlspecialchars($coupon['code']) ?></td>
                        <td><?= number_format((float)$coupon['discount_pct'], 2) ?>%</td>
                        <td><?= (int)$coupon['uses_count'] ?> / <?= (int)$coupon['max_uses'] ?></td>
                        <td><?= htmlspecialchars($coupon['valid_until']) ?></td>
                        <td>
                            <span class="badge <?= $coupon['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                                <?= $coupon['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="action-cell">
                            <form method="POST" action="../controllers/CouponController.php" class="action-form">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="coupon_id" value="<?= $coupon['id'] ?>">
                                <input type="text" name="code" value="<?= htmlspecialchars($coupon['code']) ?>" required>
                                <input type="number" name="discount_pct" value="<?= $coupon['discount_pct'] ?>" step="0.01" min="0" required>
                                <input type="number" name="max_uses" value="<?= $coupon['max_uses'] ?>" min="1" required>
                                <input type="date" name="valid_until" value="<?= $coupon['valid_until'] ?>" required>
                                <label class="checkbox">
                                    <input type="checkbox" name="is_active" <?= $coupon['is_active'] ? 'checked' : '' ?>> Active
                                </label>
                                <button type="submit" class="btn btn-sm btn-warning">Update</button>
                            </form>
                            <form method="POST" action="../controllers/CouponController.php" class="action-form">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="coupon_id" value="<?= $coupon['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this coupon?')">Delete</button>
                            </form>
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
