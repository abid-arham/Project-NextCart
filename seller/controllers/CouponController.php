<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../models/CouponModel.php';

$model     = new CouponModel($conn);
$seller_id = $_SESSION['seller_id'];
$action    = $_GET['action'] ?? 'list';
$errors    = [];

// LIST
if ($action === 'list') {
    $coupons = $model->getCouponsBySeller($seller_id);
    require_once __DIR__ . '/../views/coupons/list.php';
}

// CREATE
elseif ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $code         = strtoupper(trim($_POST['code']));
        $discount_pct = $_POST['discount_pct'];
        $max_uses     = $_POST['max_uses'];
        $valid_until  = $_POST['valid_until'];

        if (empty($code))                                          $errors[] = "Coupon code is required.";
        if (!preg_match('/^[A-Z0-9_]+$/', $code))                 $errors[] = "Code can only have letters, numbers, and underscores.";
        if (!is_numeric($discount_pct) || $discount_pct <= 0 || $discount_pct > 100) $errors[] = "Discount must be between 1 and 100.";
        if (!is_numeric($max_uses) || $max_uses < 1)              $errors[] = "Max uses must be at least 1.";
        if (empty($valid_until))                                   $errors[] = "Expiry date is required.";
        if (strtotime($valid_until) < strtotime('today'))          $errors[] = "Expiry date must be in the future.";
        if ($model->codeExists($code, $seller_id))                 $errors[] = "This coupon code already exists.";

        if (empty($errors)) {
            $model->createCoupon($seller_id, $code, $discount_pct, $max_uses, $valid_until);
            header("Location: /git/Project-NextCart/seller/controllers/CouponController.php?action=list");
            exit;
        }
    }

    require_once __DIR__ . '/../views/coupons/create.php';
}

// TOGGLE
elseif ($action === 'toggle') {
    $coupon_id = (int)$_GET['id'];
    $model->toggleCoupon($coupon_id, $seller_id);
    header("Location: /git/Project-NextCart/seller/controllers/CouponController.php?action=list");
    exit;
}

// DELETE
elseif ($action === 'delete') {
    $coupon_id = (int)$_GET['id'];
    $model->deleteCoupon($coupon_id, $seller_id);
    header("Location: /git/Project-NextCart/seller/controllers/CouponController.php?action=list");
    exit;
}