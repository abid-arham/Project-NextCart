<?php
require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/WishlistModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

$customerId    = current_customer_id();
$wishlistModel = new WishlistModel($conn);
$orderModel    = new OrderModel($conn);

$cartCount     = count($_SESSION['cart'] ?? []);
$wishlistCount = $wishlistModel->getCount($customerId);
$orders        = $orderModel->getOrdersByCustomer($customerId);
$orderCount    = count($orders);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
    <link rel="stylesheet" href="../../public/css/customer-dashboard.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Welcome, <?= htmlspecialchars(current_customer_name()) ?></h1>
        <p class="welcome-text">Here is a quick overview of your account.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Cart Items</div>
                <div class="value"><?= $cartCount ?></div>
            </div>
            <div class="stat-card green">
                <div class="label">Orders</div>
                <div class="value"><?= $orderCount ?></div>
            </div>
            <div class="stat-card purple">
                <div class="label">Wishlist</div>
                <div class="value"><?= $wishlistCount ?></div>
            </div>
        </div>

        <div class="quick-links">
            <a href="products.php"  class="quick-link-btn">Browse Products</a>
            <a href="orders.php"    class="quick-link-btn">My Orders</a>
            <a href="wishlist.php"  class="quick-link-btn">Wishlist</a>
            <a href="addresses.php" class="quick-link-btn">Addresses</a>
            <a href="profile.php"   class="quick-link-btn">Profile</a>
        </div>
    </div>
</div>
</body>
</html>