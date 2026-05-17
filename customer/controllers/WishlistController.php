<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/WishlistModel.php';

$model = new WishlistModel($conn);
$customerId = current_customer_id();
$action = $_GET['action'] ?? '';
$productId = (int)($_GET['product_id'] ?? 0);

function redirect_wishlist($query = '')
{
    $location = '../views/wishlist.php';
    if ($query !== '') {
        $location .= '?' . $query;
    }
    header('Location: ' . $location);
    exit;
}

if ($productId <= 0) {
    redirect_wishlist('error=invalid');
}

if ($action === 'add') {
    $model->add($customerId, $productId);
    redirect_wishlist('msg=added');
}

if ($action === 'remove') {
    $model->remove($customerId, $productId);
    redirect_wishlist('msg=removed');
}

redirect_wishlist();
