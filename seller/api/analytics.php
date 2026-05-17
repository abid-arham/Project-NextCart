<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
require_once __DIR__ . '/../../shared/db.php';

header('Content-Type: application/json');

$seller_id  = $_SESSION['seller_id'];
$start_date = $_GET['start'] ?? date('Y-m-01');
$end_date   = $_GET['end']   ?? date('Y-m-d');

// Total revenue
$stmt = $conn->prepare(
    "SELECT COALESCE(SUM(oi.quantity * oi.unit_price), 0) AS revenue
     FROM order_items oi
     JOIN orders o ON o.id = oi.order_id
     WHERE oi.seller_id = ?
     AND DATE(o.created_at) BETWEEN ? AND ?
     AND oi.item_status != 'cancelled'"
);
$stmt->bind_param("iss", $seller_id, $start_date, $end_date);
$stmt->execute();
$revenue = $stmt->get_result()->fetch_assoc()['revenue'];

// Total orders
$stmt2 = $conn->prepare(
    "SELECT COUNT(DISTINCT o.id) AS total_orders
     FROM orders o
     JOIN order_items oi ON oi.order_id = o.id
     WHERE oi.seller_id = ?
     AND DATE(o.created_at) BETWEEN ? AND ?"
);
$stmt2->bind_param("iss", $seller_id, $start_date, $end_date);
$stmt2->execute();
$total_orders = $stmt2->get_result()->fetch_assoc()['total_orders'];

// Top 5 products
$stmt3 = $conn->prepare(
    "SELECT p.name, SUM(oi.quantity) AS total_sold,
            SUM(oi.quantity * oi.unit_price) AS total_revenue
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     JOIN orders o ON o.id = oi.order_id
     WHERE oi.seller_id = ?
     AND DATE(o.created_at) BETWEEN ? AND ?
     GROUP BY p.id, p.name
     ORDER BY total_sold DESC
     LIMIT 5"
);
$stmt3->bind_param("iss", $seller_id, $start_date, $end_date);
$stmt3->execute();
$top_products = $stmt3->get_result()->fetch_all(MYSQLI_ASSOC);

// Order volume by day
$stmt4 = $conn->prepare(
    "SELECT DATE(o.created_at) AS date, COUNT(DISTINCT o.id) AS orders
     FROM orders o
     JOIN order_items oi ON oi.order_id = o.id
     WHERE oi.seller_id = ?
     AND DATE(o.created_at) BETWEEN ? AND ?
     GROUP BY DATE(o.created_at)
     ORDER BY date ASC"
);
$stmt4->bind_param("iss", $seller_id, $start_date, $end_date);
$stmt4->execute();
$daily_orders = $stmt4->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'revenue'      => number_format($revenue, 2),
    'total_orders' => $total_orders,
    'top_products' => $top_products,
    'daily_orders' => $daily_orders,
]);