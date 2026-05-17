<?php
require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/ProductModel.php';

$model      = new ProductModel($conn);
$categories = $model->getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Products</title>
    <link rel="stylesheet" href="../public/css/customer.css">
    <link rel="stylesheet" href="../public/css/customer-products.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card search-card">
        <h1>Browse Products</h1>
        <form id="searchForm">
            <div class="search-grid">
                <div>
                    <label>Keyword</label>
                    <input type="text" name="keyword" id="keyword" placeholder="Search products...">
                </div>
                <div>
                    <label>Category</label>
                    <select name="category_id" id="category_id">
                        <option value="0">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int)$category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Min Price</label>
                    <input type="number" step="0.01" min="0" name="min_price" id="min_price" placeholder="0">
                </div>
                <div>
                    <label>Max Price</label>
                    <input type="number" step="0.01" min="0" name="max_price" id="max_price" placeholder="Any">
                </div>
                <div>
                    <label>Min Rating</label>
                    <select name="min_rating" id="min_rating">
                        <option value="0">Any</option>
                        <option value="1">1 star+</option>
                        <option value="2">2 stars+</option>
                        <option value="3">3 stars+</option>
                        <option value="4">4 stars+</option>
                        <option value="5">5 stars</option>
                    </select>
                </div>
                <div>
                    <label>&nbsp;</label>
                    <button type="submit">Search</button>
                </div>
            </div>
        </form>
    </div>

    <div id="results">Loading products...</div>
</div>

<script>
function loadProducts() {
    const params = new URLSearchParams(new FormData(document.getElementById('searchForm')));
    fetch('../controllers/ProductSearchController.php?' + params.toString())
        .then(r => r.text())
        .then(html => { document.getElementById('results').innerHTML = html; })
        .catch(() => { document.getElementById('results').innerHTML = '<p>Error loading products.</p>'; });
}
document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    loadProducts();
});
window.addEventListener('DOMContentLoaded', loadProducts);
</script>
</body>
</html>