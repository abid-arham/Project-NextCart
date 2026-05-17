<?php
session_start();
require_once __DIR__ . '../../shared/db.php';

function require_customer_login() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
        header("Location: ../../login.php");
        exit();
    }
}

function get_categories() {
    global $conn;
    $result = $conn->query("SELECT * FROM categories ORDER BY name");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_product_average_rating($product_id) {
    global $conn;
    // Fixed: was product_ratings, correct table is reviews
    $stmt = $conn->prepare("SELECT AVG(rating) AS avg_rating, COUNT(*) AS total_ratings FROM reviews WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return [
        'average' => round($row['avg_rating'] ?? 0, 1),
        'count'   => intval($row['total_ratings'] ?? 0)
    ];
}

function get_category_name($category_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ? $row['name'] : '';
}

function get_cart_items() {
    global $conn;
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) return [];
    $ids = implode(',', array_map('intval', array_keys($cart)));
    if ($ids === '') return [];
    // Fixed: JOIN sellers properly, use correct columns
    $sql = "SELECT p.id, p.name, p.price, p.stock_qty, p.primary_image_path,
                   c.name AS category_name, s.shop_name, u.name AS seller_name, p.seller_id
            FROM products p
            JOIN categories c ON p.category_id = c.id
            JOIN sellers s ON p.seller_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE p.id IN ($ids) AND p.is_available = 1";
    $result = $conn->query($sql);
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $cart[$row['id']];
        $items[$row['id']] = $row;
    }
    return $items;
}

function calculate_cart_subtotal($items = null) {
    if ($items === null) $items = get_cart_items();
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += (float)$item['price'] * (int)$item['quantity'];
    }
    return round($subtotal, 2);
}

function format_currency($value) {
    return '৳' . number_format((float)$value, 2);
}

function get_default_address($user_id) {
    global $conn;
    // Fixed: was addresses.user_id, correct is saved_addresses.customer_id
    $stmt = $conn->prepare("SELECT a.*, z.zone_name, z.delivery_fee FROM saved_addresses a LEFT JOIN delivery_zones z ON a.zone_id = z.id WHERE a.customer_id = ? ORDER BY a.is_default DESC, a.id DESC LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_address_by_id($address_id, $user_id) {
    global $conn;
    // Fixed: was addresses, correct is saved_addresses with customer_id
    $stmt = $conn->prepare("SELECT a.*, z.zone_name, z.delivery_fee FROM saved_addresses a LEFT JOIN delivery_zones z ON a.zone_id = z.id WHERE a.id = ? AND a.customer_id = ?");
    $stmt->bind_param("ii", $address_id, $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_delivery_zones() {
    global $conn;
    $result = $conn->query("SELECT * FROM delivery_zones ORDER BY zone_name");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_order_status($order_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ? $row['status'] : 'Unknown';
}

function generate_order_delivery_date() {
    return date('Y-m-d', strtotime('+5 days'));
}

function calculate_discount($subtotal, $coupon) {
    if (!$coupon) return 0.00;
    // Fixed: shared schema uses discount_pct not discount_percent/discount_amount
    if (!empty($coupon['discount_pct'])) {
        return round($subtotal * ((float)$coupon['discount_pct'] / 100), 2);
    }
    return 0.00;
}

function load_coupon($code) {
    global $conn;
    // Fixed: check both platform_coupons and seller coupons
    $stmt = $conn->prepare(
        "SELECT *, 'platform' AS coupon_type FROM platform_coupons
         WHERE code = ? AND is_active = 1
         AND (valid_until IS NULL OR valid_until >= CURDATE())
         AND (max_uses = 0 OR uses_count < max_uses)
         UNION
         SELECT *, 'seller' AS coupon_type FROM coupons
         WHERE code = ? AND is_active = 1
         AND (valid_until IS NULL OR valid_until >= CURDATE())
         AND (max_uses = 0 OR uses_count < max_uses)
         LIMIT 1"
    );
    $stmt->bind_param("ss", $code, $code);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_wishlist_count($user_id) {
    global $conn;
    // Fixed: was user_id, correct column is customer_id
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM wishlists WHERE customer_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return intval($row['count'] ?? 0);
}

function get_order_count($user_id) {
    global $conn;
    // Fixed: was user_id, correct column is customer_id
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM orders WHERE customer_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return intval($row['count'] ?? 0);
}

function safe_post($key) {
    return trim($_POST[$key] ?? '');
}