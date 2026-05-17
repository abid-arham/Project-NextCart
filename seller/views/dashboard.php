<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/dashboard.css">
</head>
<body>

<h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
<p>Your seller dashboard is ready.</p>

<ul>
    <li><a href="/git/Project-NextCart/seller/controllers/ProductController.php?action=list">My Products</a></li>
    <li><a href="/git/Project-NextCart/seller/controllers/OrderController.php?action=list">Incoming Orders</a></li>
    <li><a href="/git/Project-NextCart/seller/controllers/CouponController.php?action=list">My Coupons</a></li>
    <li><a href="/git/Project-NextCart/seller/controllers/ReviewController.php?action=list">Product Reviews</a></li>
    <li><a href="/git/Project-NextCart/seller/controllers/ReturnController.php?action=list">Return Requests</a></li>
    <li><a href="/git/Project-NextCart/seller/views/analytics.php">Sales Analytics</a></li>
    <li><a href="/git/Project-NextCart/seller/views/earnings.php">Earnings Summary</a></li>
    <li><a href="http://localhost:8081/git/Project-NextCart/controllers/LogoutController.php">Logout</a></li>
</ul>

</body>
</html>