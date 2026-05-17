<?php

class OrderModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getOrdersBySeller($seller_id, $status_filter = null) {
        $sql = "SELECT
                    o.id            AS order_id,
                    o.created_at    AS order_date,
                    oi.id           AS item_id,
                    oi.quantity,
                    oi.unit_price,
                    oi.item_status  AS item_status,
                    p.name          AS product_name,
                    p.id            AS product_id,
                    u.name          AS customer_name,
                    u.email         AS customer_email
                FROM order_items oi
                JOIN orders o   ON o.id  = oi.order_id
                JOIN products p ON p.id  = oi.product_id
                JOIN users u    ON u.id  = o.customer_id
                WHERE p.seller_id = ?";

        $params = [$seller_id];
        $types  = "i";

        if ($status_filter && $status_filter !== 'all') {
            $sql     .= " AND oi.item_status = ?";
            $params[] = $status_filter;
            $types   .= "s";
        }

        $sql .= " ORDER BY o.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getItemById($item_id, $seller_id) {
        $sql = "SELECT oi.*, p.seller_id, p.name AS product_name,
                       u.name AS customer_name, o.created_at AS order_date
                FROM order_items oi
                JOIN products p ON p.id = oi.product_id
                JOIN orders o   ON o.id = oi.order_id
                JOIN users u    ON u.id = o.customer_id
                WHERE oi.id = ? AND p.seller_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $item_id, $seller_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function confirmItem($item_id, $seller_id) {
        $item = $this->getItemById($item_id, $seller_id);
        if (!$item || $item['item_status'] !== 'pending') return false;

        $stmt = $this->db->prepare("UPDATE order_items SET item_status = 'confirmed' WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        return $stmt->execute();
    }

    public function markShipped($item_id, $seller_id) {
        $item = $this->getItemById($item_id, $seller_id);
        if (!$item || $item['item_status'] !== 'confirmed') return false;

        $stmt = $this->db->prepare("UPDATE order_items SET item_status = 'shipped' WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        return $stmt->execute();
    }

    public function getStatusCounts($seller_id) {
        $sql = "SELECT oi.item_status AS status, COUNT(*) AS total
                FROM order_items oi
                JOIN products p ON p.id = oi.product_id
                WHERE p.seller_id = ?
                GROUP BY oi.item_status";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $seller_id);
        $stmt->execute();
        $rows   = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $counts = ['all' => 0];
        foreach ($rows as $row) {
            $counts[$row['status']] = (int)$row['total'];
            $counts['all']         += (int)$row['total'];
        }
        return $counts;
    }

    public function getOrderDetail($order_id, $seller_id) {
        $sql = "SELECT o.*, u.name AS customer_name, u.phone AS customer_phone
                FROM orders o
                JOIN users u ON u.id = o.customer_id
                JOIN order_items oi ON oi.order_id = o.id
                JOIN products p ON p.id = oi.product_id
                WHERE o.id = ? AND p.seller_id = ?
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $order_id, $seller_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getOrderItems($order_id, $seller_id) {
        $sql = "SELECT oi.*, p.name AS product_name, p.primary_image_path
                FROM order_items oi
                JOIN products p ON p.id = oi.product_id
                WHERE oi.order_id = ? AND p.seller_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $order_id, $seller_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function updateItemStatus($item_id, $seller_id, $status) 
    {
        $item = $this->getItemById($item_id, $seller_id);
        if (!$item) return false;

        $stmt = $this->db->prepare("UPDATE order_items  SET item_status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $item_id);
        return $stmt->execute();
    }

    public function markDelivered($item_id, $seller_id) 
    {
        $item = $this->getItemById($item_id, $seller_id);
        if (!$item || $item['item_status'] !==  'shipped') return false;
    
        $stmt = $this->db->prepare("UPDATE order_items  SET item_status = 'delivered' WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        return $stmt->execute();
    }
}