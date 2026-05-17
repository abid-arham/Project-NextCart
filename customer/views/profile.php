<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();

$customerId = current_customer_id();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $customerId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$msg = $_GET['msg'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>My Profile</h1>
        <?php if ($msg === 'updated'): ?><div class="alert-success">Profile updated.</div><?php endif; ?>
        <img src="../uploads/<?= htmlspecialchars($user['profile_pic'] ?? 'default.png') ?>" width="120" height="120" alt="Profile Picture">
        <p>Name: <?= htmlspecialchars($user['name'] ?? '') ?></p>
        <p>Email: <?= htmlspecialchars($user['email'] ?? '') ?></p>
        <p>Phone: <?= htmlspecialchars($user['phone'] ?? '') ?></p>
        <p>
            <a href="edit_profile.php">Edit Profile</a> |
            <a href="change_password.php">Change Password</a>
        </p>
    </div>
</div>
</body>
</html>
