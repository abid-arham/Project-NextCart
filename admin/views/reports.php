<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/ReportModel.php';

$model = new ReportModel($conn);

$month = (int)($_GET['month'] ?? date('m'));
$year = (int)($_GET['year'] ?? date('Y'));
if ($month < 1 || $month > 12) {
    $month = (int)date('m');
}
if ($year < 2000) {
    $year = (int)date('Y');
}

$summary           = $model->getMonthlySummary($month, $year);
$topSellers        = $model->getTopSellers($month, $year, 5);
$topCategories     = $model->getTopCategories($month, $year, 5);
$deliverySummary   = $model->getDeliveryPerformanceSummary($month, $year);
$agentPerformance  = $model->getAgentPerformance($month, $year, 10);
$zonePerformance   = $model->getZonePerformance($month, $year);

$monthLabel = date('F Y', strtotime(sprintf('%04d-%02d-01', $year, $month)));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Reports</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/reports.css">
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
        <a href="featured.php">Featured Items</a>
        <a href="reports.php" class="active">Reports</a>
        <div class="logout">
            <a href="../../controllers/LogoutController.php">Logout</a>
        </div>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <h1>Monthly Marketplace Report</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <div class="section report-controls">
            <form method="GET" class="inline-form">
                <select name="month">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= $m === $month ? 'selected' : '' ?>>
                            <?= date('F', strtotime("2024-$m-01")) ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <input type="number" name="year" min="2020" max="2100" value="<?= $year ?>">
                <button type="submit" class="btn btn-primary">Generate</button>
                <button type="button" class="btn btn-secondary" onclick="window.print()">Print</button>
            </form>
        </div>

        <div class="section report-summary">
            <div class="section-header">
                <h3>Summary for <?= htmlspecialchars($monthLabel) ?></h3>
                <span class="hint">GMV excludes cancelled orders. Commission uses delivered orders.</span>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="label">GMV</div>
                    <div class="value">BDT <?= number_format((float)$summary['gmv'], 2) ?></div>
                    <div class="sub">Total marketplace volume</div>
                </div>
                <div class="stat-card green">
                    <div class="label">Commission Earned</div>
                    <div class="value">BDT <?= number_format((float)$summary['commission_earned'], 2) ?></div>
                    <div class="sub">Delivered orders only</div>
                </div>
                <div class="stat-card orange">
                    <div class="label">Delivered Revenue</div>
                    <div class="value">BDT <?= number_format((float)$summary['delivered_revenue'], 2) ?></div>
                    <div class="sub">Delivered order total</div>
                </div>
                <div class="stat-card teal">
                    <div class="label">Orders</div>
                    <div class="value"><?= (int)$summary['total_orders'] ?></div>
                    <div class="sub"><?= (int)$summary['delivered_orders'] ?> delivered</div>
                </div>
            </div>
        </div>

        <div class="two-col">
            <div class="section">
                <div class="section-header">
                    <h3>Top Sellers</h3>
                </div>
                <table>
                    <tr>
                        <th>Rank</th>
                        <th>Shop</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                    </tr>
                    <?php if (empty($topSellers)): ?>
                        <tr><td colspan="4" class="empty-state">No seller data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($topSellers as $i => $seller): ?>
                        <tr>
                            <td>#<?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($seller['shop_name']) ?></td>
                            <td><?= (int)$seller['total_orders'] ?></td>
                            <td>BDT <?= number_format((float)$seller['revenue'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>

            <div class="section">
                <div class="section-header">
                    <h3>Top Categories</h3>
                </div>
                <table>
                    <tr>
                        <th>Rank</th>
                        <th>Category</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                    </tr>
                    <?php if (empty($topCategories)): ?>
                        <tr><td colspan="4" class="empty-state">No category data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($topCategories as $i => $category): ?>
                        <tr>
                            <td>#<?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($category['category_name']) ?></td>
                            <td><?= (int)$category['total_orders'] ?></td>
                            <td>BDT <?= number_format((float)$category['revenue'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <a href="dashboard.php" class="back-link">Back to Dashboard</a>

    </div>
</div>
</body>
</html>
