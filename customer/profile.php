<?php
include("common.php");
require_customer_login();
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="../public/css/customer.css">
    <link rel="stylesheet" href="../public/css/customer-profile.css">
</head>
<body>
<p><a href="dashboard.php">Dashboard</a> | <a href="orders.php">Orders</a> | <a href="wishlist.php">Wishlist</a></p>
<h2>My Profile</h2>
<img src="../uploads/<?= htmlspecialchars($user['profile_pic'] ?? 'default.png') ?>"
     class="profile-pic" alt="Profile Picture">
<div class="profile-info">
    <p><strong>Name</strong><?= htmlspecialchars($user['name'] ?? '') ?></p>
    <p><strong>Email</strong><?= htmlspecialchars($user['email'] ?? '') ?></p>
    <p><strong>Phone</strong><?= htmlspecialchars($user['phone'] ?? '') ?></p>
</div>
<div class="profile-actions">
    <a href="edit_profile.php"    class="btn btn-primary">Edit Profile</a>
    <a href="change_password.php" class="btn btn-secondary">Change Password</a>
</div>
</body>
</html>