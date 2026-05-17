<?php

require_once __DIR__ . '/../../shared/db.php';

class ProductModel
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

    public function getCategories()
    {
        $result = $this->conn->query("SELECT * FROM categories ORDER BY name");
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProductById($productId)
    {
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.name AS category_name, s.shop_name, u.name AS seller_name
             FROM products p
             JOIN categories c ON p.category_id = c.id
             JOIN sellers s ON p.seller_id = s.id
             JOIN users u ON s.user_id = u.id
             WHERE p.id = ? AND p.is_available = 1"
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getProductImages($productId)
    {
        $stmt = $this->conn->prepare(
            "SELECT image_path FROM product_images WHERE product_id = ? ORDER BY display_order ASC, id ASC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $images = [];
        while ($row = $result->fetch_assoc()) {
            $images[] = $row['image_path'];
        }
        return $images;
    }

    public function getAverageRating($productId)
    {
        $stmt = $this->conn->prepare(
            "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total_ratings
             FROM reviews WHERE product_id = ?"
        );
        if (!$stmt) {
            return ['average' => 0, 'count' => 0];
        }
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return [
            'average' => round((float)($row['avg_rating'] ?? 0), 1),
            'count' => (int)($row['total_ratings'] ?? 0)
        ];
    }

    public function searchProducts($filters)
    {
        $conditions = ['p.is_available = 1'];
        $params = [];
        $types = '';

        if (!empty($filters['keyword'])) {
            $conditions[] = '(p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ? OR u.name LIKE ? OR s.shop_name LIKE ?)';
            $keyword = '%' . $filters['keyword'] . '%';
            $types .= 'sssss';
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
        }

        if (!empty($filters['category_id'])) {
            $conditions[] = 'p.category_id = ?';
            $types .= 'i';
            $params[] = (int)$filters['category_id'];
        }

        if (!empty($filters['min_price'])) {
            $conditions[] = 'p.price >= ?';
            $types .= 'd';
            $params[] = (float)$filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $conditions[] = 'p.price <= ?';
            $types .= 'd';
            $params[] = (float)$filters['max_price'];
        }

        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';

        $sql = "
            SELECT p.*, c.name AS category_name, s.shop_name, u.name AS seller_name,
                   COALESCE(AVG(r.rating), 0) AS avg_rating, COUNT(r.id) AS rating_count
            FROM products p
            JOIN categories c ON p.category_id = c.id
            JOIN sellers s ON p.seller_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN reviews r ON r.product_id = p.id
            $where
            GROUP BY p.id
        ";

        if (!empty($filters['min_rating'])) {
            $sql .= ' HAVING COALESCE(AVG(r.rating), 0) >= ?';
            $types .= 'i';
            $params[] = (int)$filters['min_rating'];
        }

        $sql .= ' ORDER BY p.created_at DESC';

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
}

?>
