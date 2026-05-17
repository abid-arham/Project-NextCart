<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';

// ── Load filter options ───────────────────────────────────────
$categories = $conn->query(
    "SELECT id, name FROM categories ORDER BY name"
)->fetch_all(MYSQLI_ASSOC);

$sellers = $conn->query(
    "SELECT s.id, s.shop_name FROM sellers s WHERE s.is_approved = 1 ORDER BY s.shop_name"
)->fetch_all(MYSQLI_ASSOC);

// ── Apply filters ─────────────────────────────────────────────
$keyword    = trim($_GET['keyword']     ?? '');
$categoryId = (int)($_GET['category_id'] ?? 0);
$sellerId   = (int)($_GET['seller_id']   ?? 0);

$conditions = ['1=1'];
$types      = '';
$params     = [];

if ($keyword !== '') {
    $conditions[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $kw = '%' . $keyword . '%';
    $types   .= 'ss';
    $params[] = $kw;
    $params[] = $kw;
}
if ($categoryId > 0) {
    $conditions[] = 'p.category_id = ?';
    $types   .= 'i';
    $params[] = $categoryId;
}
if ($sellerId > 0) {
    $conditions[] = 'p.seller_id = ?';
    $types   .= 'i';
    $params[] = $sellerId;
}

$where = implode(' AND ', $conditions);
$sql   = "SELECT p.id, p.name, p.price, p.stock_qty, p.is_available,
                 c.name AS category_name,
                 s.shop_name,
                 u.name AS seller_name,
                 p.created_at
          FROM products p
          JOIN categories c ON c.id = p.category_id
          JOIN sellers    s ON s.id = p.seller_id
          JOIN users      u ON u.id = s.user_id
          WHERE $where
          ORDER BY p.created_at DESC
          LIMIT 300";

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$msg   = $_GET['msg']   ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/products.css">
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
        <a href="products.php" class="active">Products</a>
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
            <h1>Products Management</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg === 'removed'): ?>
            <div class="alert alert-success">Product has been removed from the platform.</div>
        <?php elseif ($msg === 'restored'): ?>
            <div class="alert alert-success">Product has been restored and is now visible.</div>
        <?php elseif ($error === 'not_found'): ?>
            <div class="alert alert-danger">Product not found.</div>
        <?php elseif ($error === 'invalid'): ?>
            <div class="alert alert-danger">Invalid request.</div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="section">
            <form method="GET" class="inline-form" id="filterForm">
                <input type="text" name="keyword" placeholder="Search product name..."
                       value="<?= htmlspecialchars($keyword) ?>">

                <select name="category_id">
                    <option value="0">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>"
                            <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="seller_id">
                    <option value="0">All Sellers</option>
                    <?php foreach ($sellers as $sel): ?>
                        <option value="<?= (int)$sel['id'] ?>"
                            <?= $sellerId === (int)$sel['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sel['shop_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-primary">Search</button>
                <a href="products.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>

        <!-- Table -->
        <div class="section">
            <div class="section-header">
                <h3>All Products</h3>
                <span><?= count($products) ?> found</span>
            </div>

            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Seller / Shop</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Listed On</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="9" class="empty-state">No products found matching your filters.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                    <tr class="<?= (int)$p['is_available'] === 0 ? 'row-muted' : '' ?>">
                        <td>#<?= (int)$p['id'] ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['category_name']) ?></td>
                        <td>
                            <div class="cell-stack">
                                <span><?= htmlspecialchars($p['shop_name']) ?></span>
                                <span class="muted"><?= htmlspecialchars($p['seller_name']) ?></span>
                            </div>
                        </td>
                        <td>$<?= number_format((float)$p['price'], 2) ?></td>
                        <td><?= (int)$p['stock_qty'] ?></td>
                        <td>
                            <?php if ((int)$p['is_available'] === 1): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Removed</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars(date('d M Y', strtotime($p['created_at']))) ?></td>
                        <td>
                            <?php if ((int)$p['is_available'] === 1): ?>
                                <form method="POST" action="../controllers/ProductController.php"
                                      style="display:inline;"
                                      onsubmit="return confirm('Remove this product from the platform?');">
                                    <input type="hidden" name="action"     value="remove">
                                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="../controllers/ProductController.php"
                                      style="display:inline;">
                                    <input type="hidden" name="action"     value="restore">
                                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-secondary">Restore</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="dashboard.php" class="back-link">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
