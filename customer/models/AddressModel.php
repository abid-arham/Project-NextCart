<?php

require_once __DIR__ . '/../../shared/db.php';

class AddressModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAddresses($customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT a.*, z.zone_name, z.delivery_fee, z.estimated_days
             FROM saved_addresses a
             LEFT JOIN delivery_zones z ON a.zone_id = z.id
             WHERE a.customer_id = ?
             ORDER BY a.is_default DESC, a.id DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAddressById($addressId, $customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT a.*, z.zone_name, z.delivery_fee, z.estimated_days
             FROM saved_addresses a
             LEFT JOIN delivery_zones z ON a.zone_id = z.id
             WHERE a.id = ? AND a.customer_id = ?"
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('ii', $addressId, $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getDefaultAddress($customerId)
    {
        $stmt = $this->conn->prepare(
            "SELECT a.*, z.zone_name, z.delivery_fee, z.estimated_days
             FROM saved_addresses a
             LEFT JOIN delivery_zones z ON a.zone_id = z.id
             WHERE a.customer_id = ?
             ORDER BY a.is_default DESC, a.id DESC LIMIT 1"
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getZones()
    {
        $result = $this->conn->query("SELECT * FROM delivery_zones ORDER BY zone_name");
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function addAddress($customerId, $data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO saved_addresses (customer_id, label, address_line, city, zone_id, is_default)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            'isssii',
            $customerId,
            $data['label'],
            $data['address_line'],
            $data['city'],
            $data['zone_id'],
            $data['is_default']
        );
        return $stmt->execute();
    }

    public function updateAddress($addressId, $customerId, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE saved_addresses
             SET label = ?, address_line = ?, city = ?, zone_id = ?, is_default = ?
             WHERE id = ? AND customer_id = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            'sssiiii',
            $data['label'],
            $data['address_line'],
            $data['city'],
            $data['zone_id'],
            $data['is_default'],
            $addressId,
            $customerId
        );
        return $stmt->execute();
    }

    public function deleteAddress($addressId, $customerId)
    {
        $stmt = $this->conn->prepare("DELETE FROM saved_addresses WHERE id = ? AND customer_id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $addressId, $customerId);
        return $stmt->execute();
    }

    public function setDefault($addressId, $customerId)
    {
        $reset = $this->conn->prepare("UPDATE saved_addresses SET is_default = 0 WHERE customer_id = ?");
        if ($reset) {
            $reset->bind_param('i', $customerId);
            $reset->execute();
        }

        $stmt = $this->conn->prepare("UPDATE saved_addresses SET is_default = 1 WHERE id = ? AND customer_id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $addressId, $customerId);
        return $stmt->execute();
    }
}

?>
