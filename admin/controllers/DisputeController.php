<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/DisputeModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/disputes.php");
    exit;
}

$model = new DisputeModel($conn);
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'note': {
        $id = (int)($_POST['dispute_id'] ?? 0);
        $note = trim($_POST['admin_note'] ?? '');
        if ($id <= 0) {
            header("Location: ../views/disputes.php?error=invalid");
            exit;
        }
        $model->updateNote($id, $note);
        header("Location: ../views/disputes.php?msg=note_saved");
        exit;
    }
    case 'resolve': {
        $id = (int)($_POST['dispute_id'] ?? 0);
        $note = trim($_POST['admin_note'] ?? '');
        if ($id <= 0) {
            header("Location: ../views/disputes.php?error=invalid");
            exit;
        }
        $model->resolveDispute($id, $note);
        header("Location: ../views/disputes.php?msg=resolved");
        exit;
    }
    default:
        header("Location: ../views/disputes.php");
        exit;
}

?>
