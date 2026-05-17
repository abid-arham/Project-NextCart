<?php

session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../../login.php");
    exit;
}
require_once '../../shared/db.php';
require_once '../models/SellerModel.php';

$model = new SellerModel($conn);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action){
    case 'approve':
        $model->approveSeller((int)$_POST['seller_id']);
        header("Location: ../views/sellers.php?msg=approved");
        exit;
    case 'reject':
        $reason = trim($_POST['reason'] ?? '');
        if ($reason === '') {
            header("Location: ../views/sellers.php?error=reason_required");
            exit;
        }
        $model->rejectSeller((int)$_POST['seller_id'], $reason);
        header("Location: ../views/sellers.php?msg=rejected");
        exit;
    case 'toggle':
        $model->toggleSellerStatus((int)$_POST['user_id'], (int)$_POST['status']);
        header("Location: ../views/sellers.php?msg=updated");
        exit;
    case 'commission':
        $rate = floatval($_POST['rate']);
        if($rate < 0 || $rate > 100){
            header("Location: ../views/sellers.php?msg=invalid_rate");
            exit;
        }
        $model->updateCommission((int)$_POST['seller_id'], $rate);
        header("Location: ../views/sellers.php?msg=commission_updated");
        exit;
    default:
        header("Location: ../views/sellers.php");
        exit;
}


?>