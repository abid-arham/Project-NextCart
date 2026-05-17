<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();

$errors = $_SESSION['password_errors'] ?? [];
unset($_SESSION['password_errors']);

$msg = $_GET['msg'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Change Password</h1>
        <?php if ($msg === 'updated'): ?><div class="alert-success">Password updated.</div><?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="POST" action="../controllers/ProfileController.php" class="form-grid">
            <input type="hidden" name="action" value="change_password">
            <label>Current Password</label>
            <input type="password" name="current_password" required>
            <label>New Password</label>
            <input type="password" name="new_password" required>
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
            <button type="submit">Change Password</button>
        </form>
    </div>
</div>
</body>
</html>
