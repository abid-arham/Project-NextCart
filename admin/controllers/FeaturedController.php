<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/FeaturedModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/featured.php");
    exit;
}

$model = new FeaturedModel($conn);
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add': {
        $type = $_POST['type'] ?? 'product';
        $referenceId = (int)($_POST['reference_id'] ?? 0);
        $displayOrder = (int)($_POST['display_order'] ?? 0);
        $imagePath = trim($_POST['image_path'] ?? '');
        $validUntil = trim($_POST['valid_until'] ?? '');
        $validUntil = $validUntil === '' ? null : $validUntil;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($referenceId <= 0) {
            header("Location: ../views/featured.php?error=invalid");
            exit;
        }

        $model->create($type, $referenceId, $displayOrder, $imagePath, $validUntil, $isActive);
        header("Location: ../views/featured.php?msg=added");
        exit;
    }
    case 'update': {
        $id = (int)($_POST['featured_id'] ?? 0);
        $type = $_POST['type'] ?? 'product';
        $referenceId = (int)($_POST['reference_id'] ?? 0);
        $displayOrder = (int)($_POST['display_order'] ?? 0);
        $imagePath = trim($_POST['image_path'] ?? '');
        $validUntil = trim($_POST['valid_until'] ?? '');
        $validUntil = $validUntil === '' ? null : $validUntil;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($id <= 0 || $referenceId <= 0) {
            header("Location: ../views/featured.php?error=invalid");
            exit;
        }

        $model->update($id, $type, $referenceId, $displayOrder, $imagePath, $validUntil, $isActive);
        header("Location: ../views/featured.php?msg=updated");
        exit;
    }
    case 'delete': {
        $id = (int)($_POST['featured_id'] ?? 0);
        if ($id <= 0) {
            header("Location: ../views/featured.php?error=invalid");
            exit;
        }
        $model->delete($id);
        header("Location: ../views/featured.php?msg=deleted");
        exit;
    }
    case 'toggle': {
        $id = (int)($_POST['featured_id'] ?? 0);
        $status = (int)($_POST['is_active'] ?? 0);
        if ($id <= 0) {
            header("Location: ../views/featured.php?error=invalid");
            exit;
        }
        $model->toggle($id, $status);
        header("Location: ../views/featured.php?msg=updated");
        exit;
    }
    default:
        header("Location: ../views/featured.php");
        exit;
}

?>
