<?php

require_once '../../shared/db.php';

class CouponModel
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
                "SELECT * FROM platform_coupons WHERE is_active = ? ORDER BY created_at DESC"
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
            "SELECT * FROM platform_coupons ORDER BY created_at DESC"
        );

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($code, $discount_pct, $max_uses, $valid_until, $is_active)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO platform_coupons (code, discount_pct, max_uses, valid_until, is_active)
             VALUES (?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sdisi', $code, $discount_pct, $max_uses, $valid_until, $is_active);
        return $stmt->execute();
    }

    public function update($id, $code, $discount_pct, $max_uses, $valid_until, $is_active)
    {
        $stmt = $this->conn->prepare(
            "UPDATE platform_coupons
             SET code = ?, discount_pct = ?, max_uses = ?, valid_until = ?, is_active = ?
             WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sdisii', $code, $discount_pct, $max_uses, $valid_until, $is_active, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM platform_coupons WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function toggle($id, $is_active)
    {
        $stmt = $this->conn->prepare(
            "UPDATE platform_coupons SET is_active = ? WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $is_active, $id);
        return $stmt->execute();
    }
}

?>
