<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'delivery_manager') {
    header("Location: /git/Project-NextCart/login.php");
    exit;
}

require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../models/ZoneModel.php';

$model   = new ZoneModel($conn);
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_zone'])) {
    $zone_name     = trim($_POST['zone_name']);
    $delivery_fee  = $_POST['delivery_fee'];
    $estimated_days = $_POST['estimated_days'];

    if (!empty($zone_name) && is_numeric($delivery_fee) && is_numeric($estimated_days)) {
        $model->addZone($zone_name, $delivery_fee, $estimated_days);
        $success = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_zone'])) {
    $zone_id = (int)$_POST['zone_id'];
    $model->deleteZone($zone_id);
    header("Location: /git/Project-NextCart/delivery/controllers/ZoneController.php");
    exit;
}

$zones = $model->getAllZones();

require_once __DIR__ . '/../views/delivery_manager/zones.php';
?>