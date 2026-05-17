<?php

class ReviewModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getReviewsBySeller($seller_id) {
        $stmt = $this->db->prepare(
            "SELECT r.*, p.name AS product_name, u.name AS customer_name
             FROM reviews r
             JOIN products p ON p.id = r.product_id
             JOIN users u ON u.id = r.customer_id
             WHERE p.seller_id = ?
             ORDER BY r.created_at DESC"
        );
        $stmt->bind_param("i", $seller_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function replyToReview($review_id, $seller_id, $reply) {
        $stmt = $this->db->prepare(
            "UPDATE reviews r
             JOIN products p ON p.id = r.product_id
             SET r.seller_reply = ?
             WHERE r.id = ? AND p.seller_id = ?"
        );
        $stmt->bind_param("sii", $reply, $review_id, $seller_id);
        return $stmt->execute();
    }
}