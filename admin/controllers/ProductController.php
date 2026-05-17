<?php

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

require_once '../../shared/db.php';

// ── Helper: redirect to products view ─────────────────────────
function redirectToProducts($query = '')
{
    $url = '../views/products.php';
    if ($query !== '') $url .= '?' . $query;
    header("Location: $url");
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ============================================================
    // REMOVE (soft-delete: set is_available = 0)
    // ============================================================
    case 'remove':

        $productId = (int)($_POST['product_id'] ?? 0);
        if ($productId <= 0) {
            redirectToProducts('error=invalid');
        }

        // Check the product exists
        $check = $conn->prepare("SELECT id FROM products WHERE id = ?");
        $check->bind_param('i', $productId);
        $check->execute();
        if ($check->get_result()->num_rows === 0) {
            redirectToProducts('error=not_found');
        }

        $stmt = $conn->prepare("UPDATE products SET is_available = 0 WHERE id = ?");
        $stmt->bind_param('i', $productId);
        $stmt->execute();

        redirectToProducts('msg=removed');


    // ============================================================
    // RESTORE (re-enable a previously removed listing)
    // ============================================================
    case 'restore':

        $productId = (int)($_POST['product_id'] ?? 0);
        if ($productId <= 0) {
            redirectToProducts('error=invalid');
        }

        $stmt = $conn->prepare("UPDATE products SET is_available = 1 WHERE id = ?");
        $stmt->bind_param('i', $productId);
        $stmt->execute();

        redirectToProducts('msg=restored');


    // ============================================================
    // AJAX SEARCH — returns JSON for live filtering
    // ============================================================
    case 'ajax_search':

        $keyword    = trim($_GET['keyword']     ?? '');
        $categoryId = (int)($_GET['category_id'] ?? 0);
        $sellerId   = (int)($_GET['seller_id']   ?? 0);

        $conditions = ['1=1'];
        $types      = '';
        $params     = [];

        if ($keyword !== '') {
            $conditions[] = '(p.name LIKE ? OR p.description LIKE ?)';
            $kw = '%' . $keyword . '%';
            $types   .= 'ss';
            $params[] = $kw;
            $params[] = $kw;
        }
        if ($categoryId > 0) {
            $conditions[] = 'p.category_id = ?';
            $types   .= 'i';
            $params[] = $categoryId;
        }
        if ($sellerId > 0) {
            $conditions[] = 'p.seller_id = ?';
            $types   .= 'i';
            $params[] = $sellerId;
        }

        $where = implode(' AND ', $conditions);
        $sql   = "SELECT p.id, p.name, p.price, p.stock_qty, p.is_available,
                         c.name AS category_name,
                         s.shop_name,
                         u.name AS seller_name,
                         p.created_at
                  FROM products p
                  JOIN categories c ON c.id = p.category_id
                  JOIN sellers    s ON s.id = p.seller_id
                  JOIN users      u ON u.id = s.user_id
                  WHERE $where
                  ORDER BY p.created_at DESC
                  LIMIT 200";

        $stmt = $conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        header('Content-Type: application/json');
        echo json_encode(['products' => $products]);
        exit;


    // ============================================================
    // DEFAULT — load the view
    // ============================================================
    default:
        redirectToProducts();
}

?>
