<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/ProductModel.php';

$productId = (int)($_GET['id'] ?? 0);
if ($productId <= 0) {
    header('Location: products.php');
    exit;
}

$model = new ProductModel($conn);
$product = $model->getProductById($productId);
if (!$product) {
    echo 'Product not found.';
    exit;
}

$images = $model->getProductImages($productId);
if (empty($images)) {
    if (!empty($product['primary_image_path'])) {
        $images[] = $product['primary_image_path'];
    } else {
        $images[] = '/NextCart/uploads/default.jpg';
    }
}

$rating = $model->getAverageRating($productId);
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <?php if ($msg === 'added'): ?>
        <div class="alert-success">Product added to cart.</div>
    <?php endif; ?>
    <?php if ($error === 'out_of_stock'): ?>
        <div class="alert-danger">Requested quantity exceeds available stock.</div>
    <?php endif; ?>

    <div class="card">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <div style="display:flex; gap:20px; flex-wrap: wrap;">
            <div>
                <?php foreach ($images as $img): ?>
                    <img src="/NextCart/uploads/<?= htmlspecialchars(ltrim($img, '/')) ?>"
     style="width:220px; height:220px; object-fit:cover; border-radius:8px; display:block; margin-bottom:12px;"
     onerror="this.src='/NextCart/uploads/default.jpg'">
                <?php endforeach; ?>
            </div>
            <div>
                <p><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
                <p><strong>Seller:</strong> <?= htmlspecialchars($product['shop_name']) ?> (<?= htmlspecialchars($product['seller_name']) ?>)</p>
                <p><strong>Price:</strong> $<?= number_format((float)$product['price'], 2) ?></p>
                <p><strong>Stock:</strong> <?= (int)$product['stock_qty'] ?></p>
                <p><strong>Average Rating:</strong> <?= number_format((float)$rating['average'], 1) ?> / 5 (<?= (int)$rating['count'] ?> reviews)</p>
                <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

                <form method="POST" action="../controllers/CartController.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int)$productId ?>">
                    <label>Quantity</label><br>
                    <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock_qty'] ?>">
                    <button type="submit">Add to Cart</button>
                </form>
                <p>
                    <a href="../controllers/WishlistController.php?action=add&product_id=<?= (int)$productId ?>">Add to Wishlist</a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
