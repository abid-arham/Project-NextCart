<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/DisputeModel.php';

$customerId = current_customer_id();
$model = new DisputeModel($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/disputes.php');
    exit;
}

$orderId = (int)($_POST['order_id'] ?? 0);
$orderItemId = (int)($_POST['order_item_id'] ?? 0);
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($orderId <= 0 || $orderItemId <= 0 || $message === '') {
    header('Location: ../views/disputes.php?error=invalid');
    exit;
}

if ($model->createDispute($customerId, $orderId, $orderItemId, $subject, $message)) {
    header('Location: ../views/disputes.php?msg=created');
    exit;
}

header('Location: ../views/disputes.php?error=failed');
exit;
