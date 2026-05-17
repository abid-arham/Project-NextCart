<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/FeaturedModel.php';

$model = new FeaturedModel($conn);
$featuredItems = $model->getAll($_GET['active'] ?? '');

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Featured Items</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/featured.css">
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
        <a href="announcements.php">Announcements</a>
        <a href="featured.php" class="active">Featured Items</a>
        <a href="reports.php">Reports</a>
        <div class="logout">
            <a href="../../controllers/LogoutController.php">Logout</a>
        </div>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <h1>Featured Items</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success">Action completed.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-danger">Invalid featured item data.</div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Add Featured Item</h3>
                <span class="hint">Highlight products or seller banners</span>
            </div>
            <form method="POST" action="../controllers/FeaturedController.php" class="inline-form">
                <input type="hidden" name="action" value="add">
                <select name="type">
                    <option value="product">Product</option>
                    <option value="seller_banner">Seller Banner</option>
                </select>
                <input type="number" name="reference_id" placeholder="Product or Seller ID" required>
                <input type="number" name="display_order" placeholder="Display order" value="0">
                <input type="text" name="image_path" placeholder="Image path (optional)">
                <input type="date" name="valid_until">
                <label class="checkbox">
                    <input type="checkbox" name="is_active" checked> Active
                </label>
                <button type="submit" class="btn btn-primary">Add Item</button>
            </form>
        </div>

        <div class="section">
            <div class="section-header">
                <h3>Featured Items</h3>
                <span><?= count($featuredItems) ?> found</span>
            </div>
            <table>
                <tr>
                    <th>Type</th>
                    <th>Reference</th>
                    <th>Order</th>
                    <th>Image</th>
                    <th>Valid Until</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php if (empty($featuredItems)): ?>
                    <tr><td colspan="7" class="empty-state">No featured items found.</td></tr>
                <?php else: ?>
                    <?php foreach ($featuredItems as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['type']) ?></td>
                        <td><?= (int)$item['reference_id'] ?></td>
                        <td><?= (int)$item['display_order'] ?></td>
                        <td><?= htmlspecialchars($item['image_path'] ?? '') ?></td>
                        <td><?= htmlspecialchars($item['valid_until'] ?? 'N/A') ?></td>
                        <td>
                            <span class="badge <?= $item['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                                <?= $item['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="action-cell">
                            <form method="POST" action="../controllers/FeaturedController.php" class="action-form">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="featured_id" value="<?= $item['id'] ?>">
                                <select name="type">
                                    <option value="product" <?= $item['type'] === 'product' ? 'selected' : '' ?>>Product</option>
                                    <option value="seller_banner" <?= $item['type'] === 'seller_banner' ? 'selected' : '' ?>>Seller Banner</option>
                                </select>
                                <input type="number" name="reference_id" value="<?= $item['reference_id'] ?>" required>
                                <input type="number" name="display_order" value="<?= $item['display_order'] ?>">
                                <input type="text" name="image_path" value="<?= htmlspecialchars($item['image_path'] ?? '') ?>">
                                <input type="date" name="valid_until" value="<?= htmlspecialchars($item['valid_until'] ?? '') ?>">
                                <label class="checkbox">
                                    <input type="checkbox" name="is_active" <?= $item['is_active'] ? 'checked' : '' ?>> Active
                                </label>
                                <button type="submit" class="btn btn-sm btn-warning">Update</button>
                            </form>
                            <form method="POST" action="../controllers/FeaturedController.php" class="action-form">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="featured_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this featured item?')">Delete</button>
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
