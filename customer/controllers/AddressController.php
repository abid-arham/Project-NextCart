<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/AddressModel.php';

$model = new AddressModel($conn);
$customerId = current_customer_id();

function redirect_addresses($query = '')
{
    $location = '../views/addresses.php';
    if ($query !== '') {
        $location .= '?' . $query;
    }
    header('Location: ' . $location);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $model->deleteAddress($id, $customerId);
        redirect_addresses('msg=deleted');
    }
    redirect_addresses('error=invalid');
}

if ($action === 'set_default') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $model->setDefault($id, $customerId);
        redirect_addresses('msg=default');
    }
    redirect_addresses('error=invalid');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $label = trim($_POST['label'] ?? '');
    $addressLine = trim($_POST['address_line'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $zoneId = (int)($_POST['zone_id'] ?? 0);
    $isDefault = isset($_POST['is_default']) ? 1 : 0;
    $editId = (int)($_POST['address_id'] ?? 0);

    if ($label === '' || $addressLine === '' || $city === '' || $zoneId <= 0) {
        redirect_addresses('error=invalid');
    }

    if ($isDefault) {
        $model->setDefault(0, $customerId);
    }

    $data = [
        'label' => $label,
        'address_line' => $addressLine,
        'city' => $city,
        'zone_id' => $zoneId,
        'is_default' => $isDefault
    ];

    if ($editId > 0) {
        $model->updateAddress($editId, $customerId, $data);
        redirect_addresses('msg=updated');
    }

    $model->addAddress($customerId, $data);
    redirect_addresses('msg=added');
}

redirect_addresses();
