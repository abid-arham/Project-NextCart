<?php
require_once __DIR__ . '/../../shared/db.php';

class CouponModel
{
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function loadCoupon($code)
    {
        // Check platform coupons first, then seller coupons
        $stmt = $this->conn->prepare(
            "SELECT *, 'platform' AS coupon_type FROM platform_coupons
             WHERE code = ? AND is_active = 1
             AND (valid_until IS NULL OR valid_until >= CURDATE())
             AND (max_uses = 0 OR uses_count < max_uses)
             UNION
             SELECT *, 'seller' AS coupon_type FROM coupons
             WHERE code = ? AND is_active = 1
             AND (valid_until IS NULL OR valid_until >= CURDATE())
             AND (max_uses = 0 OR uses_count < max_uses)
             LIMIT 1"
        );
        if (!$stmt) return null;
        $stmt->bind_param('ss', $code, $code);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function calculateDiscount($subtotal, $coupon)
    {
        if (!$coupon) return 0.00;
        // Fixed: shared schema uses discount_pct
        $discount = (float)$subtotal * ((float)($coupon['discount_pct'] ?? 0) / 100);
        return round($discount, 2);
    }

    public function incrementUsage($couponId, $type = 'platform')
    {
        // Increment correct table based on coupon type
        $table = $type === 'seller' ? 'coupons' : 'platform_coupons';
        $stmt = $this->conn->prepare("UPDATE $table SET uses_count = uses_count + 1 WHERE id = ?");
        if (!$stmt) return false;
        $stmt->bind_param('i', $couponId);
        return $stmt->execute();
    }
}