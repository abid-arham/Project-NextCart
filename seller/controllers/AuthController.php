<?php
session_start();
require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../../seller/models/SellerModel.php';

$model = new SellerModel($conn);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $phone     = trim($_POST['phone']);
    $shop_name = trim($_POST['shop_name']);
    $shop_desc = trim($_POST['shop_description']);
    $address   = trim($_POST['address']);

    if (empty($name))      $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if (empty($shop_name)) $errors[] = "Shop name is required.";
    if ($model->emailExists($email)) $errors[] = "This email is already registered.";

    $logo_path = '';
    if (!empty($_FILES['shop_logo']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['shop_logo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = "Logo must be jpg, jpeg, png, or webp.";
        } else {
            $logo_path = '../../uploads/seller_logos/' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['shop_logo']['tmp_name'], $logo_path);
        }
    }

    if (empty($errors)) {
        $model->register($name, $email, $password, $phone, $shop_name, $shop_desc, $address, $logo_path);
        header("Location: ../views/register_success.php");
        exit;
    }
}

require_once __DIR__ . '/../views/register.php';