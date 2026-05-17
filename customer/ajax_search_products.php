<?php
include("common.php");
require_customer_login();

$keyword = trim($_GET['keyword'] ?? '');
$category_id = intval($_GET['category_id'] ?? 0);
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;
$min_rating = intval($_GET['min_rating'] ?? 0);

$keywordEscaped = $conn->real_escape_string($keyword);
$sql = "SELECT p.*, u.name AS seller_name, c.name AS category_name, COALESCE(AVG(r.rating), 0) AS avg_rating, COUNT(r.id) AS rating_count
        FROM products p
        JOIN users u ON p.seller_id = u.id
        JOIN categories c ON p.category_id = c.id
        LEFT JOIN product_ratings r ON p.id = r.product_id
        WHERE p.is_active = 1";

if ($keyword !== '') {
    $safeKeyword = "%$keywordEscaped%";
    $sql .= " AND (p.name LIKE '$safeKeyword' OR p.description LIKE '$safeKeyword' OR u.name LIKE '$safeKeyword' OR c.name LIKE '$safeKeyword')";
}
if ($category_id > 0) {
    $sql .= " AND p.category_id = " . intval($category_id);
}
if ($min_price > 0) {
    $sql .= " AND p.price >= " . floatval($min_price);
}
if ($max_price > 0) {
    $sql .= " AND p.price <= " . floatval($max_price);
}
$sql .= " GROUP BY p.id";
if ($min_rating > 0) {
    $sql .= " HAVING AVG(r.rating) >= " . intval($min_rating);
}
$sql .= " ORDER BY p.created_at DESC";

$result = $conn->query($sql);
if (!$result) {
    echo '<p>Unable to load products.</p>';
    exit;
}

if ($result->num_rows === 0) {
    echo '<p>No products match your filters.</p>';
    exit;
}

while ($product = $result->fetch_assoc()):
    $avg_rating = number_format($product['avg_rating'], 1);
    $product_url = 'product.php?id=' . intval($product['id']);
    $image = '/NextCart/uploads/default.jpg';
?>
    <div style="border:1px solid #ccc; margin-bottom:16px; padding:12px;">
        <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="140" style="float:left; margin-right:12px;">
        <h3><a href="<?php echo $product_url; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
        <p><?php echo htmlspecialchars($product['category_name']); ?> • Seller: <?php echo htmlspecialchars($product['seller_name']); ?></p>
        <p><?php echo htmlspecialchars(substr($product['description'], 0, 160)); ?>...</p>
        <p>Price: $<?php echo number_format($product['price'], 2); ?></p>
        <p>Stock: <?php echo intval($product['stock']); ?> | Rating: <?php echo $avg_rating; ?> / 5 (<?php echo intval($product['rating_count']); ?>)</p>
        <form method="GET" action="product.php">
            <input type="hidden" name="id" value="<?php echo intval($product['id']); ?>">
            <button type="submit">View Product</button>
        </form>
        <div style="clear:both;"></div>
    </div>
<?php endwhile; ?>