<?php

require_once __DIR__ . '/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/ProductModel.php';

$model = new ProductModel($conn);

$filters = [
    'keyword'     => trim($_GET['keyword'] ?? ''),
    'category_id' => (int)($_GET['category_id'] ?? 0),
    'min_price'   => $_GET['min_price'] ?? '',
    'max_price'   => $_GET['max_price'] ?? '',
    'min_rating'  => (int)($_GET['min_rating'] ?? 0)
];

$products = $model->searchProducts($filters);

if (empty($products)) {
    echo '<div class="empty-state">No products match your filters.</div>';
    exit;
}

echo '<div class="product-grid">';

foreach ($products as $product) {

    // Resolve image path — check product_images first, fall back to primary_image_path
    // Resolve image path — check product_images first, fall back to primary_image_path
    $imageUrl = '/NextCart/uploads/default.jpg';
    $avgRating   = number_format((float)$product['avg_rating'], 1);
    $ratingCount = (int)$product['rating_count'];
    $stars       = str_repeat('★', round($product['avg_rating'])) . str_repeat('☆', 5 - round($product['avg_rating']));
echo '
<div class="product-card">

    <div class="product-image-wrapper">
        <img 
            src="/NextCart/uploads/default.jpg"
            alt="' . htmlspecialchars($product['name']) . '"
            class="product-image"
        >
    </div>

    <div class="product-body">

        <p class="product-category">
            ' . htmlspecialchars($product['category_name']) . '
        </p>

        <h3 class="product-title">
            ' . htmlspecialchars($product['name']) . '
        </h3>

        <p class="product-description">
            Premium quality product with reliable performance.
        </p>

        <div class="product-price">
            ৳' . number_format((float)$product['price'], 0) . '
        </div>

        <div class="product-rating">
            <span class="stars">' . $stars . '</span>
            <span class="rating-count">
                (' . $ratingCount . ' reviews)
            </span>
        </div>

        <div class="product-footer">

            <span class="shop-name">
                ' . htmlspecialchars($product['shop_name']) . '
            </span>

            <a 
                href="product.php?id=' . (int)$product['id'] . '" 
                class="view-btn"
            >
                View
            </a>

        </div>

    </div>

</div>';
}