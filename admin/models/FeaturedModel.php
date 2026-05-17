<?php

require_once '../../shared/db.php';

class FeaturedModel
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
                "SELECT * FROM featured_items WHERE is_active = ? ORDER BY display_order ASC, created_at DESC"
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
            "SELECT * FROM featured_items ORDER BY display_order ASC, created_at DESC"
        );

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($type, $reference_id, $display_order, $image_path, $valid_until, $is_active)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO featured_items (type, reference_id, display_order, image_path, valid_until, is_active)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('siissi', $type, $reference_id, $display_order, $image_path, $valid_until, $is_active);
        return $stmt->execute();
    }

    public function update($id, $type, $reference_id, $display_order, $image_path, $valid_until, $is_active)
    {
        $stmt = $this->conn->prepare(
            "UPDATE featured_items
             SET type = ?, reference_id = ?, display_order = ?, image_path = ?, valid_until = ?, is_active = ?
             WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('siissii', $type, $reference_id, $display_order, $image_path, $valid_until, $is_active, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM featured_items WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function toggle($id, $is_active)
    {
        $stmt = $this->conn->prepare(
            "UPDATE featured_items SET is_active = ? WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $is_active, $id);
        return $stmt->execute();
    }
}

?>
