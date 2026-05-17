<?php

class ReturnModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getReturnsBySeller($seller_id) {
        $stmt = $this->db->prepare(
            "SELECT rr.*, p.name AS product_name, u.name AS customer_name,
                    oi.quantity, oi.unit_price
             FROM return_requests rr
             JOIN order_items oi ON oi.id = rr.order_item_id
             JOIN products p ON p.id = oi.product_id
             JOIN users u ON u.id = rr.customer_id
             WHERE p.seller_id = ?
             ORDER BY rr.created_at DESC"
        );
        $stmt->bind_param("i", $seller_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStatus($return_id, $seller_id, $status) {
        $stmt = $this->db->prepare(
            "UPDATE return_requests rr
             JOIN order_items oi ON oi.id = rr.order_item_id
             JOIN products p ON p.id = oi.product_id
             SET rr.status = ?
             WHERE rr.id = ? AND p.seller_id = ?"
        );
        $stmt->bind_param("sii", $status, $return_id, $seller_id);
        return $stmt->execute();
    }
}