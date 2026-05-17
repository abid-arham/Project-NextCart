<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/OrderModel.php';

$customerId = current_customer_id();
$orderId = (int)($_POST['order_id'] ?? 0);
$orderItemId = (int)($_POST['order_item_id'] ?? 0);
$reason = trim($_POST['reason'] ?? '');
$requestType = trim($_POST['request_type'] ?? '');

if ($orderId <= 0 || $orderItemId <= 0 || $reason === '' || $requestType === '') {
    header('Location: ../views/order_detail.php?id=' . $orderId . '&error=invalid');
    exit;
}

$model = new OrderModel($conn);
if ($requestType === 'cancellation') {
    $model->createCancellationRequest($orderId, $orderItemId, $customerId, $reason);
    header('Location: ../views/order_detail.php?id=' . $orderId . '&msg=cancellation_requested');
    exit;
}

if ($requestType === 'return') {
    $model->createReturnRequest($orderId, $orderItemId, $customerId, $reason);
    header('Location: ../views/order_detail.php?id=' . $orderId . '&msg=return_requested');
    exit;
}

header('Location: ../views/order_detail.php?id=' . $orderId . '&error=invalid');
exit;
