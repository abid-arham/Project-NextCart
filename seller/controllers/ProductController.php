<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../auth_guard.php';
require_once __DIR__ . '/../../shared/db.php';
require_once __DIR__ . '/../models/ProductModel.php';

$model     = new ProductModel($conn);
$action    = $_GET['action'] ?? 'list';
$errors    = [];
$seller_id = $_SESSION['seller_id'];


// LIST
if ($action === 'list') {
    $products  = $model->getProductsBySeller($seller_id);
    $low_stock = $model->getLowStockProducts($seller_id);
    require_once __DIR__ . '/../views/products/list.php';
}


// ADD
elseif ($action === 'add') {
    $categories = $model->getCategories();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name        = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price       = $_POST['price'];
        $stock_qty   = $_POST['stock_qty'];
        $category_id = $_POST['category_id'];

        if (empty($name))                              $errors[] = "Product name is required.";
        if (!is_numeric($price) || $price <= 0)        $errors[] = "Enter a valid price.";
        if (!is_numeric($stock_qty) || $stock_qty < 0) $errors[] = "Enter a valid stock quantity.";
        if (empty($category_id))                       $errors[] = "Select a category.";

        $primary_image_path = '';
        if (empty($_FILES['primary_image']['name'])) {
            $errors[] = "Primary image is required.";
        } else {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext     = strtolower(pathinfo($_FILES['primary_image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $errors[] = "Primary image must be jpg, jpeg, png, or webp.";
            } else {
                $filename           = uniqid() . '.' . $ext;
                $primary_image_path = 'uploads/product_images/' . $filename;
                move_uploaded_file(
                    $_FILES['primary_image']['tmp_name'],
                    __DIR__ . '/../../uploads/product_images/' . $filename
                );
            }
        }

        if (empty($errors)) {
            $product_id = $model->addProduct(
                $seller_id, $category_id, $name, $description,
                $price, $stock_qty, $primary_image_path
            );

            if (!empty($_FILES['additional_images']['name'][0])) {
                $order = 1;
                foreach ($_FILES['additional_images']['tmp_name'] as $key => $tmp_name) {
                    if ($order > 4) break;
                    if (empty($tmp_name)) continue;
                    $ext2      = strtolower(pathinfo($_FILES['additional_images']['name'][$key], PATHINFO_EXTENSION));
                    $filename2 = uniqid() . '.' . $ext2;
                    $img_path  = 'uploads/product_images/' . $filename2;
                    move_uploaded_file(
                        $tmp_name,
                        __DIR__ . '/../../uploads/product_images/' . $filename2
                    );
                    $model->addProductImage($product_id, $img_path, $order);
                    $order++;
                }
            }

            header("Location: /git/Project-NextCart/seller/controllers/ProductController.php?action=list");
            exit;
        }
    }

    require_once __DIR__ . '/../views/products/add.php';
}


// TOGGLE AVAILABILITY
elseif ($action === 'toggle') {
    $product_id = (int)$_GET['id'];
    $model->toggleAvailability($product_id, $seller_id);
    header("Location: /git/Project-NextCart/seller/controllers/ProductController.php?action=list");
    exit;
}


// DELETE
elseif ($action === 'delete') {
    $product_id = (int)$_POST['product_id'];
    $deleted    = $model->deleteProduct($product_id, $seller_id);
    $error_msg  = '';
    if (!$deleted) {
        $error_msg = "Cannot delete — product has active orders.";
    }
    header("Location: /git/Project-NextCart/seller/controllers/ProductController.php?action=list&error=" . urlencode($error_msg));
    exit;
}


// UPDATE STOCK
elseif ($action === 'update_stock') {
    $product_id = (int)$_POST['product_id'];
    $stock_qty  = (int)$_POST['stock_qty'];

    if ($stock_qty >= 0) {
        $model->updateStock($product_id, $seller_id, $stock_qty);
    }

    header("Location: /git/Project-NextCart/seller/controllers/ProductController.php?action=list");
    exit;
}


// EDIT
elseif ($action === 'edit') {
    $product_id = (int)$_GET['id'];
    $categories = $model->getCategories();
    $product    = $model->getProductById($product_id, $seller_id);

    if (!$product) {
        header("Location: /git/Project-NextCart/seller/controllers/ProductController.php?action=list");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name        = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price       = $_POST['price'];
        $stock_qty   = $_POST['stock_qty'];
        $category_id = $_POST['category_id'];

        if (empty($name))                              $errors[] = "Product name is required.";
        if (!is_numeric($price) || $price <= 0)        $errors[] = "Enter a valid price.";
        if (!is_numeric($stock_qty) || $stock_qty < 0) $errors[] = "Enter a valid stock quantity.";
        if (empty($category_id))                       $errors[] = "Select a category.";

        if (empty($errors)) {
            $model->updateProduct($product_id, $seller_id, $category_id, $name, $description, $price, $stock_qty);

            if (!empty($_FILES['primary_image']['name'])) {
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                $ext     = strtolower(pathinfo($_FILES['primary_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    $filename           = uniqid() . '.' . $ext;
                    $primary_image_path = 'uploads/product_images/' . $filename;
                    move_uploaded_file(
                        $_FILES['primary_image']['tmp_name'],
                        __DIR__ . '/../../uploads/product_images/' . $filename
                    );
                    $stmt = $conn->prepare("UPDATE products SET primary_image_path = ? WHERE id = ?");
                    $stmt->bind_param("si", $primary_image_path, $product_id);
                    $stmt->execute();
                }
            }

            header("Location: /git/Project-NextCart/seller/controllers/ProductController.php?action=list");
            exit;
        }

        $product['name']        = $name;
        $product['description'] = $description;
        $product['price']       = $price;
        $product['stock_qty']   = $stock_qty;
        $product['category_id'] = $category_id;
    }

    require_once __DIR__ . '/../views/products/edit.php';
}