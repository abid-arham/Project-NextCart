<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/ProductModel.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$productId = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);
$quantity = $quantity > 0 ? $quantity : 1;

$model = new ProductModel($conn);

function redirect_with_message($path, $query)
{
    $location = $path;
    if ($query !== '') {
        $location .= '?' . $query;
    }
    header('Location: ' . $location);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add') {
    if ($productId <= 0) {
        redirect_with_message('../views/products.php', 'error=invalid_product');
    }

    $product = $model->getProductById($productId);
    if (!$product) {
        redirect_with_message('../views/products.php', 'error=not_found');
    }

    $maxStock = (int)$product['stock_qty'];
    $current = (int)($_SESSION['cart'][$productId] ?? 0);
    $newQty = min($current + $quantity, $maxStock);
    if ($newQty <= 0) {
        redirect_with_message('../views/product.php?id=' . $productId, 'error=out_of_stock');
    }

    $_SESSION['cart'][$productId] = $newQty;
    redirect_with_message('../views/product.php?id=' . $productId, 'msg=added');
}

if ($action === 'update') {
    if ($productId <= 0 || !isset($_SESSION['cart'][$productId])) {
        redirect_with_message('../views/cart.php', 'error=not_found');
    }

    $product = $model->getProductById($productId);
    if (!$product) {
        redirect_with_message('../views/cart.php', 'error=not_found');
    }

    $maxStock = (int)$product['stock_qty'];
    $quantity = min(max(1, $quantity), $maxStock);
    $_SESSION['cart'][$productId] = $quantity;
    redirect_with_message('../views/cart.php', 'msg=updated');
}

if ($action === 'remove') {
    if ($productId > 0) {
        unset($_SESSION['cart'][$productId]);
    }
    redirect_with_message('../views/cart.php', 'msg=removed');
}

redirect_with_message('../views/cart.php', '');
