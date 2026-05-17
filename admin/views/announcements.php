<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/AnnouncementModel.php';

$model = new AnnouncementModel($conn);
$announcements = $model->getAll($_GET['active'] ?? '');

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/announcements.css">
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
        <a href="coupons.php">Platform Coupons</a>
        <a href="announcements.php" class="active">Announcements</a>
        <a href="featured.php">Featured Items</a>
        <a href="reports.php">Reports</a>
        <div class="logout">
            <a href="../../controllers/LogoutController.php">Logout</a>
        </div>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <h1>Announcements</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success">Action completed.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-danger">Invalid announcement data.</div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Create Announcement</h3>
                <span class="hint">Publish platform-wide updates</span>
            </div>
            <form method="POST" action="../controllers/AnnouncementController.php" class="announcement-form">
                <input type="hidden" name="action" value="add">
                <input type="text" name="title" placeholder="Title" required>
                <select name="target_role">
                    <option value="all">All users</option>
                    <option value="customer">Customers</option>
                    <option value="seller">Sellers</option>
                    <option value="delivery_manager">Delivery Managers</option>
                </select>
                <textarea name="body" placeholder="Announcement message" required></textarea>
                <label class="checkbox">
                    <input type="checkbox" name="is_active" checked> Active
                </label>
                <button type="submit" class="btn btn-primary">Publish</button>
            </form>
        </div>

        <div class="section">
            <div class="section-header">
                <h3>Announcements</h3>
                <span><?= count($announcements) ?> found</span>
            </div>
            <table>
                <tr>
                    <th>Title</th>
                    <th>Target</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
                <?php if (empty($announcements)): ?>
                    <tr><td colspan="5" class="empty-state">No announcements found.</td></tr>
                <?php else: ?>
                    <?php foreach ($announcements as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['title']) ?></td>
                        <td><?= htmlspecialchars($item['target_role']) ?></td>
                        <td>
                            <span class="badge <?= $item['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                                <?= $item['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($item['created_at']) ?></td>
                        <td class="action-cell">
                            <form method="POST" action="../controllers/AnnouncementController.php" class="action-form">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="announcement_id" value="<?= $item['id'] ?>">
                                <input type="text" name="title" value="<?= htmlspecialchars($item['title']) ?>" required>
                                <select name="target_role">
                                    <option value="all" <?= $item['target_role'] === 'all' ? 'selected' : '' ?>>All</option>
                                    <option value="customer" <?= $item['target_role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                    <option value="seller" <?= $item['target_role'] === 'seller' ? 'selected' : '' ?>>Seller</option>
                                    <option value="delivery_manager" <?= $item['target_role'] === 'delivery_manager' ? 'selected' : '' ?>>Delivery</option>
                                </select>
                                <textarea name="body" required><?= htmlspecialchars($item['body']) ?></textarea>
                                <label class="checkbox">
                                    <input type="checkbox" name="is_active" <?= $item['is_active'] ? 'checked' : '' ?>> Active
                                </label>
                                <button type="submit" class="btn btn-sm btn-warning">Update</button>
                            </form>
                            <form method="POST" action="../controllers/AnnouncementController.php" class="action-form">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="announcement_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this announcement?')">Delete</button>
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
