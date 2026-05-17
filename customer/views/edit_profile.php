<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();

$customerId = current_customer_id();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $customerId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$error = $_SESSION['profile_error'] ?? '';
unset($_SESSION['profile_error']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Edit Profile</h1>
        <?php if ($error): ?><div class="alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="../controllers/ProfileController.php" enctype="multipart/form-data" class="form-grid">
            <input type="hidden" name="action" value="update_profile">
            <input type="hidden" name="current_pic" value="<?= htmlspecialchars($user['profile_pic'] ?? 'default.png') ?>">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
            <label>Profile Picture</label>
            <input type="file" name="profile_pic">
            <button type="submit">Update Profile</button>
        </form>
    </div>
</div>
</body>
</html>
