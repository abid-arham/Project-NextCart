<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php"); exit;
}
require_once '../../shared/db.php';

// ── User counts by role ──────────────────────────────────────
$stmt = $conn->query("SELECT role, COUNT(*) as total FROM users GROUP BY role");
$user_counts = [];
while ($row = $stmt->fetch_assoc()) {
    $user_counts[$row['role']] = $row['total'];
}

// ── Active sellers ───────────────────────────────────────────
$active_sellers = $conn->query("
    SELECT COUNT(*) as c FROM sellers 
    WHERE is_approved = 1
")->fetch_assoc()['c'];

// ── Pending seller approvals ─────────────────────────────────
$pending_sellers = $conn->query("
    SELECT COUNT(*) as c FROM sellers 
    WHERE is_approved = 0
")->fetch_assoc()['c'];

// ── Orders today ─────────────────────────────────────────────
$orders_today = $conn->query("
    SELECT COUNT(*) as c FROM orders 
    WHERE DATE(created_at) = CURDATE()
")->fetch_assoc()['c'];

// ── Revenue this month ───────────────────────────────────────
$revenue_month = $conn->query("
    SELECT COALESCE(SUM(total_amount), 0) as c FROM orders 
    WHERE MONTH(created_at) = MONTH(NOW()) 
    AND YEAR(created_at)    = YEAR(NOW())
    AND status = 'delivered'
")->fetch_assoc()['c'];

// ── Total revenue all time ───────────────────────────────────
$revenue_total = $conn->query("
    SELECT COALESCE(SUM(total_amount), 0) as c FROM orders 
    WHERE status = 'delivered'
")->fetch_assoc()['c'];

// ── Open disputes ────────────────────────────────────────────
$open_disputes = $conn->query("
    SELECT COUNT(*) as c FROM disputes 
    WHERE status = 'open'
")->fetch_assoc()['c'];

// ── Pending return requests ──────────────────────────────────
$pending_returns = $conn->query("
    SELECT COUNT(*) as c FROM return_requests 
    WHERE status = 'pending'
")->fetch_assoc()['c'];

// ── Total active products ────────────────────────────────────
$total_products = $conn->query("
    SELECT COUNT(*) as c FROM products 
    WHERE is_available = 1
")->fetch_assoc()['c'];

// ── Recent orders (last 5) ───────────────────────────────────
$recent_orders = $conn->query("
    SELECT o.id, o.total_amount, o.status, o.created_at,
           u.name AS customer_name
    FROM orders o
    JOIN users u ON o.customer_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// ── Recent disputes (last 5) ─────────────────────────────────
$recent_disputes = $conn->query("
    SELECT d.id, d.description, d.status, d.created_at,
           u.name  AS customer_name,
           s.shop_name
    FROM disputes d
    JOIN users u    ON d.customer_id = u.id
    JOIN sellers s  ON d.seller_id   = s.id
    ORDER BY d.created_at DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// ── Top 5 sellers by revenue ─────────────────────────────────
$top_sellers = $conn->query("
    SELECT s.shop_name,
           COUNT(DISTINCT o.id)                            AS total_orders,
           COALESCE(SUM(oi.unit_price * oi.quantity), 0)  AS revenue
    FROM sellers s
    JOIN order_items oi ON oi.seller_id = s.id
    JOIN orders o       ON o.id         = oi.order_id
    WHERE o.status = 'delivered'
    GROUP BY s.id
    ORDER BY revenue DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
</head>
<body>
<div class="wrapper">

    <!-- ── Sidebar ── -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="sellers.php">Sellers</a>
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

    <!-- ── Main ── -->
    <div class="main">

        <!-- Topbar -->
        <div class="topbar">
            <h1>Dashboard</h1>
            <span>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> &nbsp;|&nbsp; <?= date('d M Y') ?></span>
        </div>

        <!-- Pending seller alert -->
        <?php if ($pending_sellers > 0): ?>
        <div class="alert">
            <span>⚠ You have <strong><?= $pending_sellers ?></strong> seller(s) waiting for approval.</span>
            <a href="sellers.php?filter=pending">Review now →</a>
        </div>
        <?php endif; ?>

        <!-- Stat cards -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="label">Total Customers</div>
                <div class="value"><?= $user_counts['customer'] ?? 0 ?></div>
                <div class="sub">Registered buyers</div>
            </div>

            <div class="stat-card green">
                <div class="label">Active Sellers</div>
                <div class="value"><?= $active_sellers ?></div>
                <div class="sub"><?= $pending_sellers ?> pending approval</div>
            </div>

            <div class="stat-card orange">
                <div class="label">Orders Today</div>
                <div class="value"><?= $orders_today ?></div>
                <div class="sub">Placed today</div>
            </div>

            <div class="stat-card purple">
                <div class="label">Revenue This Month</div>
                <div class="value">৳<?= number_format($revenue_month, 0) ?></div>
                <div class="sub">Delivered orders only</div>
            </div>

            <div class="stat-card teal">
                <div class="label">Total Revenue</div>
                <div class="value">৳<?= number_format($revenue_total, 0) ?></div>
                <div class="sub">All time</div>
            </div>

            <div class="stat-card red">
                <div class="label">Open Disputes</div>
                <div class="value"><?= $open_disputes ?></div>
                <div class="sub"><?= $pending_returns ?> pending returns</div>
            </div>

            <div class="stat-card">
                <div class="label">Active Products</div>
                <div class="value"><?= $total_products ?></div>
                <div class="sub">Across all sellers</div>
            </div>

            <div class="stat-card">
                <div class="label">Delivery Managers</div>
                <div class="value"><?= $user_counts['delivery_manager'] ?? 0 ?></div>
                <div class="sub">Platform logistics</div>
            </div>

        </div>

        <!-- Recent orders + Recent disputes -->
        <div class="two-col">

            <div class="section">
                <div class="section-header">
                    <h3>Recent Orders</h3>
                    <a href="orders.php">View all →</a>
                </div>
                <table>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach ($recent_orders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['customer_name']) ?></td>
                        <td>৳<?= number_format($o['total_amount'], 0) ?></td>
                        <td>
                            <?php
                            $badge = match($o['status']) {
                                'delivered'  => 'badge-success',
                                'cancelled'  => 'badge-danger',
                                'pending'    => 'badge-warning',
                                'shipped'    => 'badge-info',
                                default      => 'badge-secondary'
                            };
                            ?>
                            <span class="badge <?= $badge ?>"><?= ucfirst($o['status']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="section">
                <div class="section-header">
                    <h3>Recent Disputes</h3>
                    <a href="disputes.php">View all →</a>
                </div>
                <table>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Shop</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach ($recent_disputes as $d): ?>
                    <tr>
                        <td>#<?= $d['id'] ?></td>
                        <td><?= htmlspecialchars($d['customer_name']) ?></td>
                        <td><?= htmlspecialchars($d['shop_name']) ?></td>
                        <td>
                            <span class="badge <?= $d['status'] === 'open' ? 'badge-danger' : 'badge-success' ?>">
                                <?= ucfirst($d['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

        </div>

        <!-- Top sellers -->
        <div class="section">
            <div class="section-header">
                <h3>Top Sellers by Revenue</h3>
                <a href="sellers.php">View all →</a>
            </div>
            <table>
                <tr>
                    <th>Rank</th>
                    <th>Shop Name</th>
                    <th>Total Orders</th>
                    <th>Revenue (Delivered)</th>
                </tr>
                <?php foreach ($top_sellers as $i => $s): ?>
                <tr>
                    <td>#<?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($s['shop_name']) ?></td>
                    <td><?= $s['total_orders'] ?></td>
                    <td>৳<?= number_format($s['revenue'], 0) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

    </div>
</div>
</body>
</html>