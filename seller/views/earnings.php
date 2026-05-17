<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
require_once __DIR__ . '/../../shared/db.php';

// Get commission rate
$stmt = $conn->prepare("SELECT commission_rate FROM sellers WHERE id = ?");
$stmt->bind_param("i", $_SESSION['seller_id']);
$stmt->execute();
$seller = $stmt->get_result()->fetch_assoc();
$commission_rate = $seller['commission_rate'];

// Get earnings data
$stmt2 = $conn->prepare(
    "SELECT
        SUM(oi.quantity * oi.unit_price) AS gross_revenue,
        COUNT(DISTINCT o.id) AS total_orders,
        SUM(oi.quantity) AS total_units
     FROM order_items oi
     JOIN orders o ON o.id = oi.order_id
     JOIN products p ON p.id = oi.product_id
     WHERE p.seller_id = ?
     AND oi.item_status = 'delivered'"
);
$stmt2->bind_param("i", $_SESSION['seller_id']);
$stmt2->execute();
$earnings = $stmt2->get_result()->fetch_assoc();

$gross        = $earnings['gross_revenue'] ?? 0;
$commission   = $gross * ($commission_rate / 100);
$net_payout   = $gross - $commission;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Earnings Summary</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/seller.css">
</head>
<body>

<h2>Earnings Summary</h2>
<a href="<?= BASE_URL ?>seller/views/dashboard.php">Dashboard</a>

<div style="display: flex; gap: 20px; margin: 20px 0; flex-wrap: wrap;">
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; min-width: 160px;">
        <div style="font-size: 13px; color: gray;">Gross Revenue</div>
        <div style="font-size: 24px; font-weight: bold;">৳<?= number_format($gross, 2) ?></div>
        <div style="font-size: 12px; color: gray;">From delivered orders</div>
    </div>
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; min-width: 160px;">
        <div style="font-size: 13px; color: gray;">Platform Commission</div>
        <div style="font-size: 24px; font-weight: bold; color: red;">
            -৳<?= number_format($commission, 2) ?>
        </div>
        <div style="font-size: 12px; color: gray;"><?= $commission_rate ?>% of gross</div>
    </div>
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; min-width: 160px; background: #f0fff0;">
        <div style="font-size: 13px; color: gray;">Net Payout</div>
        <div style="font-size: 24px; font-weight: bold; color: green;">
            ৳<?= number_format($net_payout, 2) ?>
        </div>
        <div style="font-size: 12px; color: gray;">After commission deduction</div>
    </div>
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; min-width: 160px;">
        <div style="font-size: 13px; color: gray;">Total Orders</div>
        <div style="font-size: 24px; font-weight: bold;"><?= $earnings['total_orders'] ?? 0 ?></div>
        <div style="font-size: 12px; color: gray;">Delivered</div>
    </div>
    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; min-width: 160px;">
        <div style="font-size: 13px; color: gray;">Total Units Sold</div>
        <div style="font-size: 24px; font-weight: bold;"><?= $earnings['total_units'] ?? 0 ?></div>
        <div style="font-size: 12px; color: gray;">Delivered items</div>
    </div>
</div>

</body>
</html>