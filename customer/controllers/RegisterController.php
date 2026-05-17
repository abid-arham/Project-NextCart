<?php

require_once __DIR__ . '/../../shared/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/register.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = trim($_POST['password'] ?? '');

$errors = [];
if ($name === '' || $email === '' || $phone === '' || $password === '') {
    $errors[] = 'All fields are required.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format.';
}
if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
}

if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_form'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ];
    header('Location: ../views/register.php');
    exit;
}

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param('s', $email);
$check->execute();
$result = $check->get_result();
if ($result->num_rows > 0) {
    $_SESSION['register_errors'] = ['Email already exists.'];
    $_SESSION['register_form'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ];
    header('Location: ../views/register.php');
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$role = 'customer';
$profilePic = 'default.png';
$isActive = 1;
$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password_hash, phone, role, profile_pic, is_active)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param('ssssssi', $name, $email, $hashedPassword, $phone, $role, $profilePic, $isActive);

if ($stmt->execute()) {
    header('Location: ../../login.php?registered=1');
    exit;
}

$_SESSION['register_errors'] = ['Registration failed. Please try again.'];
$_SESSION['register_form'] = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone
];
header('Location: ../views/register.php');
exit;
