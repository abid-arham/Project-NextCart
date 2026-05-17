<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();

$action = $_POST['action'] ?? '';
$customerId = current_customer_id();

if ($action === 'update_profile') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || $phone === '') {
        $_SESSION['profile_error'] = 'Name and phone are required.';
        header('Location: ../views/edit_profile.php');
        exit;
    }

    $profilePic = $_POST['current_pic'] ?? 'default.png';

    if (!empty($_FILES['profile_pic']['name'])) {
        $fileName = time() . '_' . basename($_FILES['profile_pic']['name']);
        $tmpName = $_FILES['profile_pic']['tmp_name'];
        $targetPath = __DIR__ . '/../uploads/' . $fileName;
        if (move_uploaded_file($tmpName, $targetPath)) {
            $profilePic = $fileName;
        }
    }

    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, profile_pic = ? WHERE id = ?");
    $stmt->bind_param('sssi', $name, $phone, $profilePic, $customerId);
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name;
        header('Location: ../views/profile.php?msg=updated');
        exit;
    }

    $_SESSION['profile_error'] = 'Update failed.';
    header('Location: ../views/edit_profile.php');
    exit;
}

if ($action === 'change_password') {
    $currentPassword = trim($_POST['current_password'] ?? '');
    $newPassword = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    $errors = [];
    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errors[] = 'All fields are required.';
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'New password and confirmation must match.';
    }
    if (strlen($newPassword) < 6) {
        $errors[] = 'New password must be at least 6 characters long.';
    }

    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->bind_param('i', $customerId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
        $errors[] = 'Current password is incorrect.';
    }

    if (!empty($errors)) {
        $_SESSION['password_errors'] = $errors;
        header('Location: ../views/change_password.php');
        exit;
    }

    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $update = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $update->bind_param('si', $newHash, $customerId);
    if ($update->execute()) {
        header('Location: ../views/change_password.php?msg=updated');
        exit;
    }

    $_SESSION['password_errors'] = ['Unable to update password.'];
    header('Location: ../views/change_password.php');
    exit;
}

header('Location: ../views/profile.php');
exit;
