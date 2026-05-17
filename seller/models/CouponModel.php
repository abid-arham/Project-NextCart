<?php

class CouponModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getCouponsBySeller($seller_id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM coupons WHERE seller_id = ? ORDER BY created_at DESC"
        );
        $stmt->bind_param("i", $seller_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function codeExists($code, $seller_id) {
        $stmt = $this->db->prepare(
            "SELECT id FROM coupons WHERE code = ? AND seller_id = ?"
        );
        $stmt->bind_param("si", $code, $seller_id);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function createCoupon($seller_id, $code, $discount_pct, $max_uses, $valid_until) {
        $stmt = $this->db->prepare(
            "INSERT INTO coupons (seller_id, code, discount_pct, max_uses, valid_until)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("isdis", $seller_id, $code, $discount_pct, $max_uses, $valid_until);
        return $stmt->execute();
    }

    public function toggleCoupon($coupon_id, $seller_id) {
        $stmt = $this->db->prepare(
            "UPDATE coupons SET is_active = NOT is_active
             WHERE id = ? AND seller_id = ?"
        );
        $stmt->bind_param("ii", $coupon_id, $seller_id);
        return $stmt->execute();
    }

    public function deleteCoupon($coupon_id, $seller_id) {
        $stmt = $this->db->prepare(
            "DELETE FROM coupons WHERE id = ? AND seller_id = ?"
        );
        $stmt->bind_param("ii", $coupon_id, $seller_id);
        return $stmt->execute();
    }
}