<?php

session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../../login.php");

}

require_once '../../shared/db.php';
require_once '../models/CategoryModel.php';

$model = new CategoryModel($conn);
$categories = $model->getAll();
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$errors = [
    'has_products' => 'Cannot delete - products exist in this category',
    'has_children' => 'Cannot delete - subcategories exist. Delete them first.',
    'empty' => 'Category name cannot be empty',
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/categories.css">
</head>
<body>
<div class="wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="sellers.php">Sellers</a>
        <a href="categories.php" class="active">Categories</a>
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
            <h1>Category Management</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success">Done: <?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-danger"><?= $errors[$error] ?? 'An error occurred.' ?></div>
        <?php endif; ?>

        <!-- Add Category -->
        <div class="section">
            <div class="section-header">
                <h3>Add New Category</h3>
            </div>
            <form method="POST" action="../controllers/CategoryController.php" class="add-form">
                <input type="hidden" name="action" value="add">
                <select name="parent_id">
                    <option value="">-- No parent (top level) --</option>
                    <?php foreach ($categories as $c): if ($c['parent_id']) continue; ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="name" placeholder="Category name" required>
                <input type="text" name="description" placeholder="Description">
                <button type="submit" class="btn btn-primary">Add Category</button>
            </form>
        </div>

        <!-- Category List -->
        <div class="section">
            <div class="section-header">
                <h3>All Categories</h3>
            </div>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Parent</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($categories as $c): ?>
                <tr>
                    <td class="cat-name">
                        <?= $c['parent_id'] ? '<span class="subcategory-indent">↳</span>' : '' ?>
                        <?= htmlspecialchars($c['name']) ?>
                    </td>
                    <td><?= htmlspecialchars($c['parent_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($c['description'] ?? '') ?></td>
                    <td class="action-cell">
                        <!-- Rename -->
                        <form method="POST" action="../controllers/CategoryController.php" class="action-form">
                            <input type="hidden" name="action" value="rename">
                            <input type="hidden" name="category_id" value="<?= $c['id'] ?>">
                            <input type="text" name="name" value="<?= htmlspecialchars($c['name']) ?>" required>
                            <input type="text" name="description" value="<?= htmlspecialchars($c['description'] ?? '') ?>">
                            <button type="submit" class="btn btn-sm btn-warning">Rename</button>
                        </form>
                        <!-- Delete -->
                        <form method="POST" action="../controllers/CategoryController.php" class="action-form">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="category_id" value="<?= $c['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this category?')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

    </div>
</div>
</body>
</html>