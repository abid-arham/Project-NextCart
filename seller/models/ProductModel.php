<?php

class ProductModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getCategories() {
        $result = mysqli_query($this->conn, "SELECT id, name FROM categories");
        $categories = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
        return $categories;
    }

    public function addProduct($seller_id, $category_id, $name, $description, $price, $stock_qty, $primary_image_path) 
    {
    $stmt = mysqli_prepare($this->conn,
        "INSERT INTO products (seller_id, category_id, name, description, price, stock_qty, primary_image_path)
         VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iissdis", $seller_id, $category_id, $name, $description, $price, $stock_qty, $primary_image_path);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($this->conn);
    }

    public function addProductImage($product_id, $image_path, $display_order) {
        $stmt = mysqli_prepare($this->conn,
            "INSERT INTO product_images (product_id, image_path, display_order) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "isi", $product_id, $image_path, $display_order);
        return mysqli_stmt_execute($stmt);
    }

    public function getProductsBySeller($seller_id) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.seller_id = ?
             ORDER BY p.created_at DESC"
        );
        mysqli_stmt_bind_param($stmt, "i", $seller_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
        return $products;
    }

    public function getProductById($product_id, $seller_id) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT * FROM products WHERE id = ? AND seller_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $product_id, $seller_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function updateProduct($product_id, $seller_id, $category_id, $name, $description, $price, $stock_qty) {
        $stmt = mysqli_prepare($this->conn,
            "UPDATE products SET category_id=?, name=?, description=?, price=?, stock_qty=?
             WHERE id=? AND seller_id=?"
        );
        mysqli_stmt_bind_param($stmt, "issdiii", $category_id, $name, $description, $price, $stock_qty, $product_id, $seller_id);
        return mysqli_stmt_execute($stmt);
    }

    public function toggleAvailability($product_id, $seller_id) {
        $stmt = mysqli_prepare($this->conn,
            "UPDATE products SET is_available = NOT is_available WHERE id = ? AND seller_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $product_id, $seller_id);
        return mysqli_stmt_execute($stmt);
    }

    public function deleteProduct($product_id, $seller_id) {
        $check = mysqli_prepare($this->conn,
            "SELECT COUNT(*) as cnt FROM order_items
             WHERE product_id = ? AND item_status IN ('pending','confirmed','shipped')"
        );
        mysqli_stmt_bind_param($check, "i", $product_id);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);
        $row = mysqli_fetch_assoc($result);

        if ($row['cnt'] > 0) {
            return false;
        }

        $stmt = mysqli_prepare($this->conn,
            "DELETE FROM products WHERE id = ? AND seller_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $product_id, $seller_id);
        return mysqli_stmt_execute($stmt);
    }

    public function getLowStockProducts($seller_id, $threshold = 5) {
        $stmt = mysqli_prepare($this->conn,
            "SELECT * FROM products WHERE seller_id = ? AND stock_qty <= ? AND is_available = 1"
        );
        mysqli_stmt_bind_param($stmt, "ii", $seller_id, $threshold);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
        return $products;
    }

    public function updateStock($product_id, $seller_id, $stock_qty) {
        $stmt = mysqli_prepare($this->conn,
            "UPDATE products SET stock_qty = ? WHERE id = ? AND seller_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "iii", $stock_qty, $product_id, $seller_id);
        return mysqli_stmt_execute($stmt);
    }
}