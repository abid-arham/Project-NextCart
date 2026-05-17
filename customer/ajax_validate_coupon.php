<?php
include("common.php");
require_customer_login();
header('Content-Type: application/json');

$code = trim($_GET['code'] ?? '');
$subtotal = floatval($_GET['subtotal'] ?? 0);
if ($code === '') {
    echo json_encode(['valid' => false, 'message' => 'Coupon code is required.']);
    exit();
}
$coupon = load_coupon($code);
if (!$coupon) {
    echo json_encode(['valid' => false, 'message' => 'Coupon is invalid or expired.']);
    exit();
}
if ($subtotal < floatval($coupon['min_order'])) {
    echo json_encode(['valid' => false, 'message' => 'Cart total is below the coupon minimum order value.']);
    exit();
}
$discount = calculate_discount($subtotal, $coupon);
$message = $discount > 0 ? 'Discount will be $' . number_format($discount, 2) : 'Coupon applied.';

echo json_encode(['valid' => true, 'message' => $message, 'discount' => $discount]);
exit();