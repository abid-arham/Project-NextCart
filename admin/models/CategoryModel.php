<?php

require_once '../../shared/db.php';

class CategoryModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $result = $this->conn->query(
            "SELECT c.*, p.name AS parent_name
            FROM categories c
            LEFT JOIN categories p ON c.parent_id = p.id
            ORDER BY c.parent_id IS NOT NULL, c.parent_id, c.name"
        );

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function add($name, $description, $parent_id) {
        if ($parent_id === null) {
            $stmt = $this->conn->prepare(
                "INSERT INTO categories (parent_id, name, description) VALUES (NULL, ?, ?)"
            );
            $stmt->bind_param("ss", $name, $description);
        } else {
            $stmt = $this->conn->prepare(
                "INSERT INTO categories (parent_id, name, description) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("iss", $parent_id, $name, $description);
        }

        return $stmt->execute();
    }

    public function update($id, $name, $description) {
        $stmt = $this->conn->prepare(
            "UPDATE categories SET name = ?, description = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $name, $description, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function hasChildren($id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS c FROM categories WHERE parent_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['c'] ?? 0) > 0;
    }

    public function hasProducts($id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS c FROM products WHERE category_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['c'] ?? 0) > 0;
    }
}

?>
