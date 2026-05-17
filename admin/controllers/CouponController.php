<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/CouponModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/coupons.php");
    exit;
}

$model = new CouponModel($conn);
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add': {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $discount = (float)($_POST['discount_pct'] ?? 0);
        $maxUses = (int)($_POST['max_uses'] ?? 1);
        $validUntil = $_POST['valid_until'] ?? '';
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($code === '' || $discount <= 0 || $discount > 100 || $validUntil === '') {
            header("Location: ../views/coupons.php?error=invalid");
            exit;
        }

        $model->create($code, $discount, $maxUses, $validUntil, $isActive);
        header("Location: ../views/coupons.php?msg=added");
        exit;
    }
    case 'update': {
        $id = (int)($_POST['coupon_id'] ?? 0);
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $discount = (float)($_POST['discount_pct'] ?? 0);
        $maxUses = (int)($_POST['max_uses'] ?? 1);
        $validUntil = $_POST['valid_until'] ?? '';
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($id <= 0 || $code === '' || $discount <= 0 || $discount > 100 || $validUntil === '') {
            header("Location: ../views/coupons.php?error=invalid");
            exit;
        }

        $model->update($id, $code, $discount, $maxUses, $validUntil, $isActive);
        header("Location: ../views/coupons.php?msg=updated");
        exit;
    }
    case 'delete': {
        $id = (int)($_POST['coupon_id'] ?? 0);
        if ($id <= 0) {
            header("Location: ../views/coupons.php?error=invalid");
            exit;
        }
        $model->delete($id);
        header("Location: ../views/coupons.php?msg=deleted");
        exit;
    }
    case 'toggle': {
        $id = (int)($_POST['coupon_id'] ?? 0);
        $status = (int)($_POST['is_active'] ?? 0);
        if ($id <= 0) {
            header("Location: ../views/coupons.php?error=invalid");
            exit;
        }
        $model->toggle($id, $status);
        header("Location: ../views/coupons.php?msg=updated");
        exit;
    }
    default:
        header("Location: ../views/coupons.php");
        exit;
}

?>
