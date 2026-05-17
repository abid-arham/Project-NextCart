<?php
require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../controllers/CartHelper.php';

$items    = get_cart_items();
$subtotal = calculate_cart_subtotal($items);
$msg      = $_GET['msg']   ?? '';
$error    = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>
    <link rel="stylesheet" href="../public/css/customer.css">
    <link rel="stylesheet" href="../public/css/customer-cart.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Shopping Cart</h1>

        <?php if ($msg === 'updated'): ?><div class="alert-success">Quantity updated.</div><?php endif; ?>
        <?php if ($msg === 'removed'): ?><div class="alert-success">Item removed.</div><?php endif; ?>
        <?php if ($error === 'not_found'): ?><div class="alert-danger">Cart item not found.</div><?php endif; ?>

        <?php if (empty($items)): ?>
            <div class="empty-state">Your cart is empty. <a href="products.php">Browse products</a></div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?><br><small style="color:#888;"><?= htmlspecialchars($item['shop_name']) ?></small></td>
                        <td>৳<?= number_format((float)$item['price'], 2) ?></td>
                        <td>
                            <form method="POST" action="../controllers/CartController.php" class="cart-qty-form">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                <input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>" min="1" max="<?= (int)$item['stock_qty'] ?>">
                                <button type="submit" class="btn btn-sm btn-secondary">Update</button>
                            </form>
                        </td>
                        <td>৳<?= number_format((float)$item['price'] * (int)$item['quantity'], 2) ?></td>
                        <td>
                            <form method="POST" action="../controllers/CartController.php">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <strong>Subtotal: ৳<?= number_format((float)$subtotal, 2) ?></strong>
            </div>
            <div class="cart-actions">
                <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>