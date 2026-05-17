<?php

require_once '../../shared/db.php';

class SellerModel{
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function getAllSellers(){
        $result = $this->conn->query(
            "SELECT s.*, u.name, u.email, u.phone, u.is_active FROM sellers s 
            JOIN users u ON s.user_id = u.id
            ORDER BY s.created_at DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);

    }

    public function getSellerById($id){
        $stmt = $this->conn->prepare("
        SELECT s.*, u.name, u.email, u.phone, u.is_active
        FROM sellers s JOIN users u ON s.user_id = u.id
        WHERE s.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function approveSeller($id){
        $stmt = $this->conn->prepare(
            "UPDATE sellers
             SET is_approved = 1, rejection_reason = NULL, rejected_at = NULL, approved_at = NOW()
             WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            return false;
        }

        $stmt2 = $this->conn->prepare(
            "UPDATE users SET is_active = 1 WHERE id = (SELECT user_id FROM sellers WHERE id = ?)"
        );
        if (!$stmt2) {
            return false;
        }
        $stmt2->bind_param("i", $id);
        return $stmt2->execute();
    }

    public function rejectSellerById($id, $reason){
        $stmt = $this->conn->prepare(
            "UPDATE sellers
             SET is_approved = 0, rejection_reason = ?, rejected_at = NOW()
             WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("si", $reason, $id);
        if (!$stmt->execute()) {
            return false;
        }

        $stmt2 = $this->conn->prepare(
            "UPDATE users SET is_active = 0 WHERE id = (SELECT user_id FROM sellers WHERE id = ?)"
        );
        if (!$stmt2) {
            return false;
        }
        $stmt2->bind_param("i", $id);
        return $stmt2->execute();
    }

    public function rejectSeller($id, $reason){
        return $this->rejectSellerById($id, $reason);
    }

    public function toggleSellerStatus($user_id, $status){
        $stmt = $this->conn->prepare("UPDATE users SET is_active = ? where id = ?");
        $stmt->bind_param("ii", $status, $user_id);
        return $stmt->execute();

    }

    public function updateCommission($seller_id, $rate){
        $stmt = $this->conn->prepare("UPDATE sellers SET commission_rate = ? WHERE id = ?");
        $stmt->bind_param("di", $rate, $seller_id);
        return $stmt->execute();
    }
}

?>