<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/AnnouncementModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/announcements.php");
    exit;
}

$model = new AnnouncementModel($conn);
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add': {
        $title = trim($_POST['title'] ?? '');
        $body = trim($_POST['body'] ?? '');
        $targetRole = $_POST['target_role'] ?? 'all';
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($title === '' || $body === '') {
            header("Location: ../views/announcements.php?error=invalid");
            exit;
        }

        $model->create($title, $body, $targetRole, $isActive);
        header("Location: ../views/announcements.php?msg=added");
        exit;
    }
    case 'update': {
        $id = (int)($_POST['announcement_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $body = trim($_POST['body'] ?? '');
        $targetRole = $_POST['target_role'] ?? 'all';
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($id <= 0 || $title === '' || $body === '') {
            header("Location: ../views/announcements.php?error=invalid");
            exit;
        }

        $model->update($id, $title, $body, $targetRole, $isActive);
        header("Location: ../views/announcements.php?msg=updated");
        exit;
    }
    case 'delete': {
        $id = (int)($_POST['announcement_id'] ?? 0);
        if ($id <= 0) {
            header("Location: ../views/announcements.php?error=invalid");
            exit;
        }
        $model->delete($id);
        header("Location: ../views/announcements.php?msg=deleted");
        exit;
    }
    case 'toggle': {
        $id = (int)($_POST['announcement_id'] ?? 0);
        $status = (int)($_POST['is_active'] ?? 0);
        if ($id <= 0) {
            header("Location: ../views/announcements.php?error=invalid");
            exit;
        }
        $model->toggle($id, $status);
        header("Location: ../views/announcements.php?msg=updated");
        exit;
    }
    default:
        header("Location: ../views/announcements.php");
        exit;
}

?>
