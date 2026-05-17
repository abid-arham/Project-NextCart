<?php

require_once '../../shared/db.php';

class AnnouncementModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll($active = '')
    {
        if ($active === '1' || $active === '0') {
            $stmt = $this->conn->prepare(
                "SELECT * FROM announcements WHERE is_active = ? ORDER BY created_at DESC"
            );
            if (!$stmt) {
                return [];
            }
            $activeValue = (int)$active;
            $stmt->bind_param('i', $activeValue);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        $result = $this->conn->query(
            "SELECT * FROM announcements ORDER BY created_at DESC"
        );

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($title, $body, $target_role, $is_active)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO announcements (title, body, target_role, is_active)
             VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sssi', $title, $body, $target_role, $is_active);
        return $stmt->execute();
    }

    public function update($id, $title, $body, $target_role, $is_active)
    {
        $stmt = $this->conn->prepare(
            "UPDATE announcements
             SET title = ?, body = ?, target_role = ?, is_active = ?
             WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sssii', $title, $body, $target_role, $is_active, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM announcements WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function toggle($id, $is_active)
    {
        $stmt = $this->conn->prepare(
            "UPDATE announcements SET is_active = ? WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $is_active, $id);
        return $stmt->execute();
    }
}

?>
