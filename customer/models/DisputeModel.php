<?php

require_once __DIR__ . '/../../shared/db.php';

class DisputeModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function createDispute($customerId, $orderId, $orderItemId, $subject, $message)
    {
        $sellerStmt = $this->conn->prepare(
            "SELECT seller_id FROM order_items WHERE id = ? AND order_id = ?"
        );
        if (!$sellerStmt) {
            return false;
        }
        $sellerStmt->bind_param('ii', $orderItemId, $orderId);
        $sellerStmt->execute();
        $item = $sellerStmt->get_result()->fetch_assoc();
        if (!$item) {
            return false;
        }

        $description = trim($subject) !== ''
            ? "Subject: " . $subject . "\n\n" . $message
            : $message;

        $stmt = $this->conn->prepare(
            "INSERT INTO disputes (customer_id, seller_id, order_id, description, status)
             VALUES (?, ?, ?, ?, 'open')"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('iiis', $customerId, $item['seller_id'], $orderId, $description);
        return $stmt->execute();
    }

    public function getDisputes($customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT d.*, o.total_amount, s.shop_name
             FROM disputes d
             JOIN orders o ON d.order_id = o.id
             JOIN sellers s ON d.seller_id = s.id
             WHERE d.customer_id = ?
             ORDER BY d.created_at DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

?>
