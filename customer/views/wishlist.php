<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/WishlistModel.php';

$model = new WishlistModel($conn);
$items = $model->getWishlist(current_customer_id());
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Wishlist</h1>
        <?php if ($msg === 'added'): ?><div class="alert-success">Product added to wishlist.</div><?php endif; ?>
        <?php if ($msg === 'removed'): ?><div class="alert-success">Product removed from wishlist.</div><?php endif; ?>
        <?php if ($error === 'invalid'): ?><div class="alert-danger">Invalid product selection.</div><?php endif; ?>

        <?php if (empty($items)): ?>
            <p>Your wishlist is empty.</p>
        <?php else: ?>
            <?php foreach ($items as $product): ?>
                <div class="product-card">
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p><?= htmlspecialchars($product['category_name']) ?> | Seller: <?= htmlspecialchars($product['shop_name']) ?></p>
                        <p>Price: $<?= number_format((float)$product['price'], 2) ?></p>
                        <p>
                            <a href="product.php?id=<?= (int)$product['id'] ?>">View</a> |
                            <a href="../controllers/WishlistController.php?action=remove&product_id=<?= (int)$product['id'] ?>">Remove</a>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
