<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: /git/Project-NextCart/login.php");
    exit;
}

if (!isset($_SESSION['seller_id']) || !isset($_SESSION['name'])) {
    require_once __DIR__ . '/../shared/db.php';

    $stmt = $conn->prepare(
        "SELECT s.id AS seller_id, u.name
         FROM sellers s
         JOIN users u ON u.id = s.user_id
         WHERE u.id = ?"
    );
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {
        $_SESSION['seller_id'] = $row['seller_id'];
        $_SESSION['name']      = $row['name'];
    }
}