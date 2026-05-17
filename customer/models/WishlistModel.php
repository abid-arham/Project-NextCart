<?php

require_once __DIR__ . '/../../shared/db.php';

class WishlistModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function add($customerId, $productId)
    {
        $stmt = $this->conn->prepare(
            "INSERT IGNORE INTO wishlists (customer_id, product_id) VALUES (?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $customerId, $productId);
        return $stmt->execute();
    }

    public function remove($customerId, $productId)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM wishlists WHERE customer_id = ? AND product_id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $customerId, $productId);
        return $stmt->execute();
    }

    public function getWishlist($customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.name AS category_name, s.shop_name, u.name AS seller_name
             FROM wishlists w
             JOIN products p ON w.product_id = p.id
             JOIN categories c ON p.category_id = c.id
             JOIN sellers s ON p.seller_id = s.id
             JOIN users u ON s.user_id = u.id
             WHERE w.customer_id = ? AND p.is_available = 1
             ORDER BY w.added_at DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getCount($customerId)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS count FROM wishlists WHERE customer_id = ?");
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['count'] ?? 0);
    }
}

?>
