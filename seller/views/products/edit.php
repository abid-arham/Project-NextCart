<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../../auth_guard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/products.css">
</head>
<body>

<h2>Edit Product</h2>
<a href="/git/Project-NextCart/seller/controllers/ProductController.php?action=list">Back to Products</a>

<?php if (!empty($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data"
      action="/git/Project-NextCart/seller/controllers/ProductController.php?action=edit&id=<?= $product['id'] ?>">

    <div>
        <label>Product Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>

    <div>
        <label>Price (BDT)</label>
        <input type="number" name="price" step="0.01" min="0" value="<?= $product['price'] ?>" required>
    </div>

    <div>
        <label>Stock Quantity</label>
        <input type="number" name="stock_qty" min="0" value="<?= $product['stock_qty'] ?>" required>
    </div>

    <div>
        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select a category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"
                    <?= ($product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Current Primary Image</label><br>
        <?php if ($product['primary_image_path']): ?>
            <img src="/git/Project-NextCart/<?= $product['primary_image_path'] ?>"
                 width="100" height="100" style="object-fit:cover;">
        <?php endif; ?>
    </div>

    <div>
        <label>Change Primary Image (optional)</label>
        <input type="file" name="primary_image" accept="image/*">
    </div>

    <button type="submit">Save Changes</button>
</form>

</body>
</html>