<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/CartHelper.php';
require_once __DIR__ . '/../models/AddressModel.php';
require_once __DIR__ . '/../models/CouponModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

$customerId = current_customer_id();
$items = get_cart_items();

if (empty($items)) {
    header('Location: ../views/cart.php?error=empty');
    exit;
}

$addressId = (int)($_POST['address_id'] ?? 0);
$paymentMethod = trim($_POST['payment_method'] ?? '');
$couponCode = trim($_POST['coupon_code'] ?? '');

$errors = [];
$addressModel = new AddressModel($conn);
$couponModel = new CouponModel($conn);
$orderModel = new OrderModel($conn);

$address = $addressId > 0 ? $addressModel->getAddressById($addressId, $customerId) : null;
if (!$address) {
    $errors[] = 'Please select a valid shipping address.';
}

if ($paymentMethod === '') {
    $errors[] = 'Please choose a payment method.';
}

foreach ($items as $item) {
    if ((int)$item['quantity'] > (int)$item['stock_qty']) {
        $errors[] = 'Insufficient stock for ' . $item['name'] . '.';
    }
}

$coupon = null;
if ($couponCode !== '') {
    $coupon = $couponModel->loadCoupon($couponCode);
    if (!$coupon) {
        $errors[] = 'Coupon code is invalid or expired.';
    }
}

if (!empty($errors)) {
    $_SESSION['checkout_errors'] = $errors;
    $_SESSION['checkout_form'] = [
        'address_id' => $addressId,
        'payment_method' => $paymentMethod,
        'coupon_code' => $couponCode
    ];
    header('Location: ../views/checkout.php');
    exit;
}

$subtotal = calculate_cart_subtotal($items);
$shippingFee = (float)($address['delivery_fee'] ?? 0);
$discount = $coupon ? $couponModel->calculateDiscount($subtotal, $coupon) : 0.00;
$total = round($subtotal + $shippingFee - $discount, 2);

$shippingAddress = trim(
    ($address['label'] ?? '') . ' - ' .
    ($address['address_line'] ?? '') . ', ' .
    ($address['city'] ?? '') .
    (!empty($address['zone_name']) ? ' (' . $address['zone_name'] . ')' : '')
);

$couponId = $coupon ? (int)$coupon['id'] : null;
$orderId = $orderModel->createOrder(
    $customerId,
    $shippingAddress,
    (int)($address['zone_id'] ?? 0),
    $paymentMethod,
    $subtotal,
    $discount,
    $total,
    $couponId,
    $items
);

if ($orderId <= 0) {
    $_SESSION['checkout_errors'] = ['Unable to place order. Please try again.'];
    header('Location: ../views/checkout.php');
    exit;
}

if ($couponId) {
    $couponModel->incrementUsage($couponId);
}

unset($_SESSION['cart']);
header('Location: ../views/order_confirmation.php?order_id=' . $orderId);
exit;
