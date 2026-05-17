<?php

session_start();
require_once __DIR__ . '/../../shared/db.php';

function require_customer_login()
{
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'customer') {
        header('Location: ../../login.php');
        exit;
    }
}

function current_customer_id()
{
    return (int)($_SESSION['user_id'] ?? 0);
}

function current_customer_name()
{
    return (string)($_SESSION['user_name'] ?? '');
}

?>
