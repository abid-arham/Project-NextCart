<?php

require_once '../../shared/db.php';

class ReportModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getMonthlySummary($month, $year)
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = date('Y-m-t', strtotime($start));

        $stmt = $this->conn->prepare(
            "SELECT
                COUNT(*) AS total_orders,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) AS delivered_orders,
                COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN total_amount ELSE 0 END), 0) AS gmv,
                COALESCE(SUM(CASE WHEN status = 'delivered' THEN total_amount ELSE 0 END), 0) AS delivered_revenue
             FROM orders
             WHERE DATE(created_at) BETWEEN ? AND ?"
        );
        if (!$stmt) {
            return [
                'total_orders' => 0,
                'delivered_orders' => 0,
                'gmv' => 0,
                'delivered_revenue' => 0,
                'commission_earned' => 0
            ];
        }
        $stmt->bind_param('ss', $start, $end);
        $stmt->execute();
        $summary = $stmt->get_result()->fetch_assoc();

        $stmt2 = $this->conn->prepare(
            "SELECT
                COALESCE(SUM(oi.unit_price * oi.quantity * (s.commission_rate / 100)), 0) AS commission_total
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             JOIN sellers s ON s.id = oi.seller_id
             WHERE o.status = 'delivered'
             AND DATE(o.created_at) BETWEEN ? AND ?"
        );
        if ($stmt2) {
            $stmt2->bind_param('ss', $start, $end);
            $stmt2->execute();
            $commission = $stmt2->get_result()->fetch_assoc();
            $summary['commission_earned'] = $commission['commission_total'] ?? 0;
        } else {
            $summary['commission_earned'] = 0;
        }

        return $summary;
    }

    public function getTopSellers($month, $year, $limit = 5)
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = date('Y-m-t', strtotime($start));

        $stmt = $this->conn->prepare(
            "SELECT s.shop_name,
                    COUNT(DISTINCT o.id) AS total_orders,
                    COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS revenue
             FROM sellers s
             JOIN order_items oi ON oi.seller_id = s.id
             JOIN orders o ON o.id = oi.order_id
             WHERE o.status = 'delivered'
             AND DATE(o.created_at) BETWEEN ? AND ?
             GROUP BY s.id
             ORDER BY revenue DESC
             LIMIT ?"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('ssi', $start, $end, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTopCategories($month, $year, $limit = 5)
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = date('Y-m-t', strtotime($start));

        $stmt = $this->conn->prepare(
            "SELECT c.name AS category_name,
                    COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS revenue,
                    COUNT(DISTINCT o.id) AS total_orders
             FROM categories c
             JOIN products p ON p.category_id = c.id
             JOIN order_items oi ON oi.product_id = p.id
             JOIN orders o ON o.id = oi.order_id
             WHERE o.status = 'delivered'
             AND DATE(o.created_at) BETWEEN ? AND ?
             GROUP BY c.id
             ORDER BY revenue DESC
             LIMIT ?"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('ssi', $start, $end, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

?>
