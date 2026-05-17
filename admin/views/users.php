<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';
require_once '../models/UserModel.php';

$model = new UserModel($conn);

$search = trim($_GET['search'] ?? '');
$role = $_GET['role'] ?? 'all';
$viewId = (int)($_GET['view_id'] ?? 0);

$allowedRoles = ['customer', 'seller', 'delivery_manager', 'admin'];
if (!in_array($role, $allowedRoles, true)) {
    $role = 'all';
}

if ($search !== '') {
    $users = $role === 'all'
        ? $model->searchUsers($search)
        : $model->searchUsersByRole($search, $role);
} else {
    $users = $role === 'all'
        ? $model->getAllUsers()
        : $model->getUsersByRole($role);
}

$viewUser = $viewId > 0 ? $model->getUserById($viewId) : null;

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$filters = [];
if ($role !== 'all') {
    $filters['role'] = $role;
}
if ($search !== '') {
    $filters['search'] = $search;
}
$filterQuery = http_build_query($filters);
$filterSuffix = $filterQuery !== '' ? ('&' . $filterQuery) : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
    <link rel="stylesheet" href="../../public/css/users.css">
</head>
<body>

<div class="wrapper">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="sellers.php">Sellers</a>
        <a href="categories.php">Categories</a>
        <a href="users.php" class="active">Users</a>
        <a href="orders.php">Orders</a>
        <a href="disputes.php">Disputes</a>
        <a href="coupons.php">Platform Coupons</a>
        <a href="announcements.php">Announcements</a>
        <a href="featured.php">Featured Items</a>
        <a href="reports.php">Reports</a>
        <div class="logout">
            <a href="../../controllers/LogoutController.php">Logout</a>
        </div>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <h1>User Management</h1>
            <span><?= date('d M Y') ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="alert-success">
                <?php
                switch ($msg) {
                    case 'suspended':
                        echo 'User suspended successfully.';
                        break;
                    case 'activated':
                        echo 'User activated successfully.';
                        break;
                    default:
                        echo 'Action completed.';
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert-danger">
                <?php
                switch ($error) {
                    case 'not_found':
                        echo 'User not found.';
                        break;
                    case 'protected':
                        echo 'Admin accounts cannot be modified.';
                        break;
                    default:
                        echo 'Something went wrong.';
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Search and Filters</h3>
                <span class="hint">Live search enabled</span>
            </div>
            <form method="GET" class="inline-form" id="user-filter-form">
                <input
                    type="text"
                    name="search"
                    id="user-search"
                    placeholder="Search name, email, phone"
                    value="<?= htmlspecialchars($search) ?>"
                >
                <select name="role" id="user-role">
                    <option value="all" <?= $role === 'all' ? 'selected' : '' ?>>All roles</option>
                    <option value="customer" <?= $role === 'customer' ? 'selected' : '' ?>>Customers</option>
                    <option value="seller" <?= $role === 'seller' ? 'selected' : '' ?>>Sellers</option>
                    <option value="delivery_manager" <?= $role === 'delivery_manager' ? 'selected' : '' ?>>Delivery Managers</option>
                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admins</option>
                </select>
                <button type="submit" class="btn btn-primary">Apply</button>
            </form>
        </div>

        <?php if ($viewUser): ?>
            <div class="section user-detail">
                <div class="section-header">
                    <h3>User Details</h3>
                    <a href="users.php<?= $filterQuery ? '?' . $filterQuery : '' ?>">Clear</a>
                </div>
                <div class="detail-grid">
                    <div><strong>Name:</strong> <?= htmlspecialchars($viewUser['name']) ?></div>
                    <div><strong>Email:</strong> <?= htmlspecialchars($viewUser['email']) ?></div>
                    <div><strong>Phone:</strong> <?= htmlspecialchars($viewUser['phone'] ?? 'N/A') ?></div>
                    <div><strong>Role:</strong> <?= htmlspecialchars($viewUser['role']) ?></div>
                    <div><strong>Status:</strong> <?= $viewUser['is_active'] ? 'Active' : 'Suspended' ?></div>
                    <div><strong>Joined:</strong> <?= htmlspecialchars($viewUser['created_at']) ?></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="section">
            <div class="section-header">
                <h3>Users</h3>
                <span><?= count($users) ?> found</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="user-table-body">
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['phone']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>
                        <td>
                            <?php if ($user['is_active']): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Suspended</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($user['created_at']) ?></td>
                        <td class="action-cell">
                            <a class="btn btn-sm btn-secondary" href="users.php?view_id=<?= $user['id'] ?><?= $filterSuffix ?>">View</a>

                            <?php if ($user['role'] !== 'admin'): ?>
                                <?php if ($user['is_active']): ?>
                                    <form method="POST" action="../controllers/UserController.php">
                                        <input type="hidden" name="action" value="suspend">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <button class="btn btn-sm btn-warning" type="submit"
                                            onclick="return confirm('Suspend this user?')">Suspend</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="../controllers/UserController.php">
                                        <input type="hidden" name="action" value="activate">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <button class="btn btn-sm btn-success" type="submit">Activate</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge badge-secondary">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="dashboard.php" class="back-link">Back to Dashboard</a>

    </div>
</div>

<script>
const searchInput = document.getElementById('user-search');
const roleSelect = document.getElementById('user-role');
const tableBody = document.getElementById('user-table-body');
let debounceTimer = null;

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderRows(users) {
    if (!Array.isArray(users)) {
        tableBody.innerHTML = '';
        return;
    }

    tableBody.innerHTML = users.map((user) => {
        const isActive = Number(user.is_active) === 1;
        const isAdmin = user.role === 'admin';
        const statusBadge = isActive
            ? '<span class="badge badge-success">Active</span>'
            : '<span class="badge badge-danger">Suspended</span>';

        let actions = `<a class="btn btn-sm btn-secondary" href="users.php?view_id=${escapeHtml(user.id)}">View</a>`;

        if (!isAdmin) {
            if (isActive) {
                actions += `
                    <form method="POST" action="../controllers/UserController.php">
                        <input type="hidden" name="action" value="suspend">
                        <input type="hidden" name="user_id" value="${escapeHtml(user.id)}">
                        <button class="btn btn-sm btn-warning" type="submit" onclick="return confirm('Suspend this user?')">Suspend</button>
                    </form>
                `;
            } else {
                actions += `
                    <form method="POST" action="../controllers/UserController.php">
                        <input type="hidden" name="action" value="activate">
                        <input type="hidden" name="user_id" value="${escapeHtml(user.id)}">
                        <button class="btn btn-sm btn-success" type="submit">Activate</button>
                    </form>
                `;
            }
        } else {
            actions += '<span class="badge badge-secondary">Protected</span>';
        }

        return `
            <tr>
                <td>${escapeHtml(user.id)}</td>
                <td>${escapeHtml(user.name)}</td>
                <td>${escapeHtml(user.email)}</td>
                <td>${escapeHtml(user.phone || '')}</td>
                <td>${escapeHtml(user.role)}</td>
                <td>${statusBadge}</td>
                <td>${escapeHtml(user.created_at)}</td>
                <td class="action-cell">${actions}</td>
            </tr>
        `;
    }).join('');
}

function fetchUsers() {
    const keyword = searchInput.value.trim();
    const role = roleSelect.value;

    const url = `../controllers/UserController.php?action=ajax_search&keyword=${encodeURIComponent(keyword)}&role=${encodeURIComponent(role)}`;

    fetch(url)
        .then((response) => response.json())
        .then((data) => renderRows(data.users || []))
        .catch(() => {});
}

searchInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchUsers, 300);
});

roleSelect.addEventListener('change', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchUsers, 150);
});
</script>

</body>
</html>
