<?php

require_once __DIR__ . '/CustomerGuard.php';

function get_cart_items()
{
    global $conn;
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) {
        return [];
    }

    $ids = array_map('intval', array_keys($cart));
    if (empty($ids)) {
        return [];
    }

    $idList = implode(',', $ids);
    $sql = "
        SELECT p.id, p.name, p.price, p.stock_qty, p.primary_image_path,
               c.name AS category_name,
               s.shop_name,
               u.name AS seller_name,
               p.seller_id
        FROM products p
        JOIN categories c ON p.category_id = c.id
        JOIN sellers s ON p.seller_id = s.id
        JOIN users u ON s.user_id = u.id
        WHERE p.id IN ($idList) AND p.is_available = 1
    ";

    $result = $conn->query($sql);
    if (!$result) {
        return [];
    }

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $cart[$row['id']] ?? 0;
        $items[$row['id']] = $row;
    }

    return $items;
}

function calculate_cart_subtotal($items)
{
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += (float)$item['price'] * (int)$item['quantity'];
    }
    return round($subtotal, 2);
}

function format_currency($value)
{
    return '$' . number_format((float)$value, 2);
}

?>
