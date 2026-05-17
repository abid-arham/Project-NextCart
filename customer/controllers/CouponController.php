<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/CouponModel.php';

header('Content-Type: application/json');

$code = trim($_GET['code'] ?? '');
$subtotal = (float)($_GET['subtotal'] ?? 0);
if ($code === '') {
    echo json_encode(['valid' => false, 'message' => 'Coupon code is required.']);
    exit;
}

$model = new CouponModel($conn);
$coupon = $model->loadCoupon($code);
if (!$coupon) {
    echo json_encode(['valid' => false, 'message' => 'Coupon is invalid or expired.']);
    exit;
}

$discount = $model->calculateDiscount($subtotal, $coupon);
$message = $discount > 0 ? 'Discount will be $' . number_format($discount, 2) : 'Coupon applied.';

echo json_encode(['valid' => true, 'message' => $message, 'discount' => $discount]);
exit;
