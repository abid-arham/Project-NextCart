<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'delivery_manager') {
    header("Location: /git/Project-NextCart/login.php");
    exit;
}

require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../models/AgentModel.php';

$model   = new AgentModel($conn);
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_agent'])) {
    $name         = trim($_POST['name']);
    $phone        = trim($_POST['phone']);
    $vehicle_type = $_POST['vehicle_type'];

    if (!empty($name) && !empty($phone)) {
        $model->addAgent($name, $phone, $vehicle_type);
        $success = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_agent'])) {
    $agent_id = (int)$_POST['agent_id'];
    $model->toggleStatus($agent_id);
    header("Location: /git/Project-NextCart/delivery/controllers/AgentController.php");
    exit;
}

$agents = $model->getAllAgents();

require_once __DIR__ . '/../views/delivery_manager/agents.php';
?>