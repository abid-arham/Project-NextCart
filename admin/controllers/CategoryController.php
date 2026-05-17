<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/CategoryModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/categories.php");
    exit;
}

$model = new CategoryModel($conn);
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add': {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $parentRaw = $_POST['parent_id'] ?? '';
        $parent_id = $parentRaw === '' ? null : (int)$parentRaw;

        if ($name === '') {
            header("Location: ../views/categories.php?error=empty");
            exit;
        }

        $model->add($name, $description, $parent_id);
        header("Location: ../views/categories.php?msg=added");
        exit;
    }
    case 'rename': {
        $id = (int)($_POST['category_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($id <= 0 || $name === '') {
            header("Location: ../views/categories.php?error=empty");
            exit;
        }

        $model->update($id, $name, $description);
        header("Location: ../views/categories.php?msg=updated");
        exit;
    }
    case 'delete': {
        $id = (int)($_POST['category_id'] ?? 0);
        if ($id <= 0) {
            header("Location: ../views/categories.php?error=empty");
            exit;
        }

        if ($model->hasProducts($id)) {
            header("Location: ../views/categories.php?error=has_products");
            exit;
        }

        if ($model->hasChildren($id)) {
            header("Location: ../views/categories.php?error=has_children");
            exit;
        }

        $model->delete($id);
        header("Location: ../views/categories.php?msg=deleted");
        exit;
    }
    default:
        header("Location: ../views/categories.php");
        exit;
}

?>
