<?php
include("common.php");
require_customer_login();
$user_id = $_SESSION['user_id'];
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = trim($_POST['current_password'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($current_password === '' || $new_password === '' || $confirm_password === '') {
        $errors[] = 'All fields are required.';
    } elseif ($new_password !== $confirm_password) {
        $errors[] = 'New password and confirmation must match.';
    } elseif (strlen($new_password) < 6) {
        $errors[] = 'New password must be at least 6 characters long.';
    } else {
        $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if (!$user || !password_verify($current_password, $user['password_hash'])) {
            $errors[] = 'Current password is incorrect.';
        } else {
            $newHash = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $update->bind_param('si', $newHash, $user_id);
            if ($update->execute()) {
                $message = 'Password updated successfully.';
            } else {
                $errors[] = 'Unable to update password. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
</head>
<body>
<p><a href="profile.php">Back to Profile</a> | <a href="dashboard.php">Dashboard</a></p>
<h1>Change Password</h1>
<?php if (!empty($message)): ?><p style="color:green;"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<?php if (!empty($errors)): ?>
    <div style="color:red;"><ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form method="POST">
    <label>Current Password</label><br>
    <input type="password" name="current_password"><br><br>
    <label>New Password</label><br>
    <input type="password" name="new_password"><br><br>
    <label>Confirm New Password</label><br>
    <input type="password" name="confirm_password"><br><br>
    <button type="submit">Change Password</button>
</form>
</body>
</html>