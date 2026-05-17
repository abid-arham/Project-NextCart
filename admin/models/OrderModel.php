<?php

require_once '../../shared/db.php';

class OrderModel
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

    public function getOrders($filters)
    {
        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($filters['status'])) {
            $conditions[] = 'o.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = 'DATE(o.created_at) >= ?';
            $types .= 's';
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = 'DATE(o.created_at) <= ?';
            $types .= 's';
            $params[] = $filters['date_to'];
        }

        if (!empty($filters['customer_id'])) {
            $conditions[] = 'o.customer_id = ?';
            $types .= 'i';
            $params[] = (int)$filters['customer_id'];
        }

        if (!empty($filters['customer_query'])) {
            $conditions[] = '(u.name LIKE ? OR u.email LIKE ?)';
            $types .= 'ss';
            $keyword = '%' . $filters['customer_query'] . '%';
            $params[] = $keyword;
            $params[] = $keyword;
        }

        if (!empty($filters['seller_id'])) {
            $conditions[] = 'EXISTS (
                SELECT 1 FROM order_items oi2
                WHERE oi2.order_id = o.id AND oi2.seller_id = ?
            )';
            $types .= 'i';
            $params[] = (int)$filters['seller_id'];
        }

        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';

        $sql = "
            SELECT
                o.id,
                o.total_amount,
                o.status,
                o.created_at,
                u.name AS customer_name,
                u.email AS customer_email,
                COUNT(DISTINCT oi.seller_id) AS seller_count,
                GROUP_CONCAT(DISTINCT s.shop_name ORDER BY s.shop_name SEPARATOR ', ') AS seller_names
            FROM orders o
            JOIN users u ON o.customer_id = u.id
            LEFT JOIN order_items oi ON oi.order_id = o.id
            LEFT JOIN sellers s ON s.id = oi.seller_id
            $where
            GROUP BY o.id
            ORDER BY o.created_at DESC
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

    public function getSellerOptions()
    {
        $result = $this->conn->query(
            "SELECT id, shop_name FROM sellers ORDER BY shop_name"
        );

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

?>
