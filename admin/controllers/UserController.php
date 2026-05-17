<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/UserModel.php';

$model = new UserModel($conn);

function normalizeRole($role)
{
    $allowed = ['customer', 'seller', 'delivery_manager', 'admin'];
    if (in_array($role, $allowed, true)) {
        return $role;
    }

    return 'all';
}

function redirectToUsers($query = '')
{
    $location = "../views/users.php";
    if ($query !== '') {
        $location .= '?' . $query;
    }

    header("Location: " . $location);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action)
{
    // ==================================================
    // SUSPEND USER
    // ==================================================

    case 'suspend':

        $userId = (int) ($_POST['user_id'] ?? 0);

        $user = $model->getUserById($userId);

        // User not found
        if (!$user) {
            redirectToUsers("error=not_found");
        }

        // Prevent admin suspension
        if ($user['role'] === 'admin') {
            redirectToUsers("error=protected");
        }

        $model->suspendUser($userId);

        redirectToUsers("msg=suspended");


    // ==================================================
    // ACTIVATE USER
    // ==================================================

    case 'activate':

        $userId = (int) ($_POST['user_id'] ?? 0);

        $user = $model->getUserById($userId);

        // User not found
        if (!$user) {
            redirectToUsers("error=not_found");
        }

        // Prevent admin activation manipulation
        if ($user['role'] === 'admin') {
            redirectToUsers("error=protected");
        }

        $model->activateUser($userId);

        redirectToUsers("msg=activated");


    // ==================================================
    // SEARCH USERS
    // ==================================================

    case 'search':

        $keyword = trim($_GET['keyword'] ?? '');
        $role = normalizeRole($_GET['role'] ?? 'all');

        $params = [];
        if ($keyword !== '') {
            $params['search'] = $keyword;
        }
        if ($role !== 'all') {
            $params['role'] = $role;
        }

        $query = http_build_query($params);

        redirectToUsers($query);


    // ==================================================
    // AJAX SEARCH USERS
    // ==================================================

    case 'ajax_search':

        $keyword = trim($_GET['keyword'] ?? '');
        $role = normalizeRole($_GET['role'] ?? 'all');

        if ($keyword !== '') {
            if ($role === 'all') {
                $users = $model->searchUsers($keyword);
            } else {
                $users = $model->searchUsersByRole($keyword, $role);
            }
        } else {
            if ($role === 'all') {
                $users = $model->getAllUsers();
            } else {
                $users = $model->getUsersByRole($role);
            }
        }

        header('Content-Type: application/json');
        echo json_encode(['users' => $users]);
        exit;

        redirectToUsers("search=" . urlencode($keyword));


    // ==================================================
    // DEFAULT
    // ==================================================

    default:

        redirectToUsers();
}
