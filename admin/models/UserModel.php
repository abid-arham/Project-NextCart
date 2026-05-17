<?php

require_once '../../shared/db.php';

class UserModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // ==================================================
    // GET ALL USERS
    // ==================================================

    public function getAllUsers()
    {
        $query = "
            SELECT
                id,
                name,
                email,
                phone,
                role,
                is_active,
                created_at
            FROM users
            ORDER BY created_at DESC
        ";

        $result = $this->conn->query($query);
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ==================================================
    // GET USER BY ID
    // ==================================================

    public function getUserById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT
                id,
                name,
                email,
                phone,
                role,
                is_active,
                created_at
            FROM users
            WHERE id = ?
        ");
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // ==================================================
    // SUSPEND USER
    // ==================================================

    public function suspendUser($id)
    {
        $stmt = $this->conn->prepare("
            UPDATE users
            SET is_active = 0
            WHERE id = ?
        ");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // ==================================================
    // ACTIVATE USER
    // ==================================================

    public function activateUser($id)
    {
        $stmt = $this->conn->prepare("
            UPDATE users
            SET is_active = 1
            WHERE id = ?
        ");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // ==================================================
    // SEARCH USERS
    // ==================================================

    public function searchUsers($keyword)
    {
        $keyword = "%{$keyword}%";

        $stmt = $this->conn->prepare("
            SELECT
                id,
                name,
                email,
                phone,
                role,
                is_active,
                created_at
            FROM users
            WHERE
                name LIKE ?
                OR email LIKE ?
                OR phone LIKE ?
                OR role LIKE ?
            ORDER BY created_at DESC
        ");
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param(
            "ssss",
            $keyword,
            $keyword,
            $keyword,
            $keyword
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // ==================================================
    // GET USERS BY ROLE
    // ==================================================

    public function getUsersByRole($role)
    {
        $stmt = $this->conn->prepare("
            SELECT
                id,
                name,
                email,
                phone,
                role,
                is_active,
                created_at
            FROM users
            WHERE role = ?
            ORDER BY created_at DESC
        ");
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("s", $role);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // ==================================================
    // SEARCH USERS BY ROLE
    // ==================================================

    public function searchUsersByRole($keyword, $role)
    {
        $keyword = "%{$keyword}%";

        $stmt = $this->conn->prepare("
            SELECT
                id,
                name,
                email,
                phone,
                role,
                is_active,
                created_at
            FROM users
            WHERE role = ?
            AND (
                name LIKE ?
                OR email LIKE ?
                OR phone LIKE ?
            )
            ORDER BY created_at DESC
        ");
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param(
            "ssss",
            $role,
            $keyword,
            $keyword,
            $keyword
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // ==================================================
    // COUNT USERS BY ROLE
    // ==================================================

    public function countUsersByRole()
    {
        $query = "
            SELECT
                role,
                COUNT(*) AS total
            FROM users
            GROUP BY role
        ";

        $result = $this->conn->query($query);
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
