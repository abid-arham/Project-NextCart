<?php

require_once __DIR__ . '/../../shared/db.php';

class OrderModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getOrdersByCustomer($customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT o.*, z.zone_name, z.estimated_days
             FROM orders o
             LEFT JOIN delivery_zones z ON o.zone_id = z.id
             WHERE o.customer_id = ?
             ORDER BY o.created_at DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getOrderById($orderId, $customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT o.*, z.zone_name, z.delivery_fee, z.estimated_days
             FROM orders o
             LEFT JOIN delivery_zones z ON o.zone_id = z.id
             WHERE o.id = ? AND o.customer_id = ?"
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('ii', $orderId, $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getOrderItems($orderId)
    {
        $stmt = $this->conn->prepare(
            "SELECT oi.*, p.name
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = ?"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getCustomerOrderItems($customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT oi.id AS order_item_id, oi.order_id, p.name AS product_name,
                    s.shop_name, s.id AS seller_id
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             JOIN products p ON p.id = oi.product_id
             JOIN sellers s ON s.id = oi.seller_id
             WHERE o.customer_id = ?
             ORDER BY o.created_at DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getReturnRequests($orderId, $customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT r.*, p.name AS product_name
             FROM return_requests r
             JOIN order_items oi ON r.order_item_id = oi.id
             JOIN products p ON oi.product_id = p.id
             WHERE r.order_id = ? AND r.customer_id = ?
             ORDER BY r.created_at DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('ii', $orderId, $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getCancellationRequests($orderId, $customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT c.*, p.name AS product_name
             FROM cancellation_requests c
             JOIN order_items oi ON c.order_item_id = oi.id
             JOIN products p ON oi.product_id = p.id
             WHERE c.order_id = ? AND c.customer_id = ?
             ORDER BY c.created_at DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('ii', $orderId, $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function createReturnRequest($orderId, $orderItemId, $customerId, $reason)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO return_requests (order_id, order_item_id, customer_id, reason, status)
             VALUES (?, ?, ?, ?, 'pending')"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('iiis', $orderId, $orderItemId, $customerId, $reason);
        return $stmt->execute();
    }

    public function createCancellationRequest($orderId, $orderItemId, $customerId, $reason)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO cancellation_requests (order_id, order_item_id, customer_id, reason, status)
             VALUES (?, ?, ?, ?, 'pending')"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('iiis', $orderId, $orderItemId, $customerId, $reason);
        return $stmt->execute();
    }

    public function createOrder($customerId, $shippingAddress, $zoneId, $paymentMethod, $subtotal, $discount, $total, $couponId, $items)
    {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO orders
                 (customer_id, shipping_address, zone_id, payment_method, subtotal, discount_amount, total_amount, status, coupon_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?)"
            );
            if (!$stmt) {
                $this->conn->rollback();
                return 0;
            }
            $stmt->bind_param('isissddi', $customerId, $shippingAddress, $zoneId, $paymentMethod, $subtotal, $discount, $total, $couponId);
            if (!$stmt->execute()) {
                $this->conn->rollback();
                return 0;
            }
            $orderId = $this->conn->insert_id;

            foreach ($items as $item) {
                $insertItem = $this->conn->prepare(
                    "INSERT INTO order_items (order_id, product_id, seller_id, quantity, unit_price, item_status)
                     VALUES (?, ?, ?, ?, ?, 'pending')"
                );
                if (!$insertItem) {
                    $this->conn->rollback();
                    return 0;
                }
                $insertItem->bind_param(
                    'iiiid',
                    $orderId,
                    $item['id'],
                    $item['seller_id'],
                    $item['quantity'],
                    $item['price']
                );
                if (!$insertItem->execute()) {
                    $this->conn->rollback();
                    return 0;
                }

                $updateStock = $this->conn->prepare(
                    "UPDATE products SET stock_qty = stock_qty - ? WHERE id = ? AND stock_qty >= ?"
                );
                if (!$updateStock) {
                    $this->conn->rollback();
                    return 0;
                }
                $updateStock->bind_param('iii', $item['quantity'], $item['id'], $item['quantity']);
                if (!$updateStock->execute()) {
                    $this->conn->rollback();
                    return 0;
                }
            }

            $this->conn->commit();
            return $orderId;
        } catch (Throwable $e) {
            $this->conn->rollback();
            return 0;
        }
    }
}

?>
