<?php
include("common.php");
require_customer_login();
$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';
$product_id = intval($_GET['product_id'] ?? 0);
$message = '';

if ($action === 'add' && $product_id > 0) {
    $stmt = $conn->prepare("INSERT IGNORE INTO wishlists (user_id, product_id) VALUES (?, ?)");
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    $message = 'Product added to wishlist.';
}
if ($action === 'remove' && $product_id > 0) {
    $stmt = $conn->prepare("DELETE FROM wishlists WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    $message = 'Product removed from wishlist.';
}

$stmt = $conn->prepare("SELECT p.*, c.name AS category_name, u.name AS seller_name FROM wishlists w JOIN products p ON w.product_id = p.id JOIN categories c ON p.category_id = c.id JOIN users u ON p.seller_id = u.id WHERE w.user_id = ? AND p.is_active = 1 ORDER BY w.added_at DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Wishlist</title>
</head>
<body>
<p><a href="dashboard.php">Dashboard</a> | <a href="products.php">Browse Products</a> | <a href="cart.php">Cart</a></p>
<h1>Wishlist</h1>
<?php if ($message): ?><p style="color:green;"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<?php if ($result->num_rows === 0): ?>
    <p>Your wishlist is empty.</p>
<?php else: ?>
    <?php while ($product = $result->fetch_assoc()): ?>
        <div style="border:1px solid #ccc; margin-bottom:16px; padding:12px;">
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p><?php echo htmlspecialchars($product['category_name']); ?> | Seller: <?php echo htmlspecialchars($product['seller_name']); ?></p>
            <p>Price: $<?php echo number_format($product['price'], 2); ?></p>
            <p><a href="product.php?id=<?php echo intval($product['id']); ?>">View</a> | <a href="wishlist.php?action=remove&product_id=<?php echo intval($product['id']); ?>">Remove</a></p>
        </div>
    <?php endwhile; ?>
<?php endif; ?>
</body>
</html>