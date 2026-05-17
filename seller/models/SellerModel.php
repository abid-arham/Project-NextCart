<?php
require_once __DIR__ . '/../../shared/db.php';

class SellerModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function emailExists($email) {
        $stmt = mysqli_prepare($this->conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        return mysqli_stmt_num_rows($stmt) > 0;
    }

    public function register($name, $email, $password, $phone, $shop_name, $shop_desc, $address, $logo_path) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($this->conn,
            "INSERT INTO users (name, email, password_hash, phone, role) VALUES (?, ?, ?, ?, 'seller')"
        );
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hash, $phone);
        mysqli_stmt_execute($stmt);
        $user_id = mysqli_insert_id($this->conn);

        $stmt2 = mysqli_prepare($this->conn,
            "INSERT INTO sellers (user_id, shop_name, shop_description, address, shop_logo_path) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt2, "issss", $user_id, $shop_name, $shop_desc, $address, $logo_path);
        return mysqli_stmt_execute($stmt2);
    }

    public function getSellerByEmail($email) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT u.id, u.name, u.password_hash, u.is_active, s.id AS seller_id, s.is_approved
             FROM users u
             JOIN sellers s ON s.user_id = u.id
             WHERE u.email = ? AND u.role = 'seller'"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }
}