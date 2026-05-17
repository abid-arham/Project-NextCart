<?php

require_once '../../shared/db.php';

class DisputeModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    private function bindParams($stmt, $types, $params)
    {
        $bindParams = [];
        $bindParams[] = $types;
        foreach ($params as $index => $value) {
            $bindParams[] = &$params[$index];
        }
        call_user_func_array([$stmt, 'bind_param'], $bindParams);
    }

    public function getDisputes($filters)
    {
        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($filters['status'])) {
            $conditions[] = 'd.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = 'DATE(d.created_at) >= ?';
            $types .= 's';
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = 'DATE(d.created_at) <= ?';
            $types .= 's';
            $params[] = $filters['date_to'];
        }

        if (!empty($filters['seller_id'])) {
            $conditions[] = 'd.seller_id = ?';
            $types .= 'i';
            $params[] = (int)$filters['seller_id'];
        }

        if (!empty($filters['order_id'])) {
            $conditions[] = 'd.order_id = ?';
            $types .= 'i';
            $params[] = (int)$filters['order_id'];
        }

        if (!empty($filters['search'])) {
            $conditions[] = '(u.name LIKE ? OR u.email LIKE ? OR s.shop_name LIKE ?)';
            $types .= 'sss';
            $keyword = '%' . $filters['search'] . '%';
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
        }

        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';

        $sql = "
            SELECT
                d.id,
                d.order_id,
                d.description,
                d.status,
                d.admin_note,
                d.created_at,
                d.resolved_at,
                u.name AS customer_name,
                u.email AS customer_email,
                s.shop_name
            FROM disputes d
            JOIN users u ON d.customer_id = u.id
            JOIN sellers s ON d.seller_id = s.id
            $where
            ORDER BY d.created_at DESC
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return [];
        }

        if ($types !== '') {
            $this->bindParams($stmt, $types, $params);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getDisputeById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT
                d.id,
                d.order_id,
                d.description,
                d.status,
                d.admin_note,
                d.created_at,
                d.resolved_at,
                u.name AS customer_name,
                u.email AS customer_email,
                u.phone AS customer_phone,
                s.shop_name
            FROM disputes d
            JOIN users u ON d.customer_id = u.id
            JOIN sellers s ON d.seller_id = s.id
            WHERE d.id = ?"
        );
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateNote($id, $note)
    {
        $stmt = $this->conn->prepare(
            "UPDATE disputes SET admin_note = ? WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('si', $note, $id);
        return $stmt->execute();
    }

    public function resolveDispute($id, $note)
    {
        $stmt = $this->conn->prepare(
            "UPDATE disputes
             SET admin_note = ?, status = 'resolved', resolved_at = NOW()
             WHERE id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('si', $note, $id);
        return $stmt->execute();
    }
}

?>
