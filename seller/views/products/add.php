<?php
define('BASE_URL', '/git/Project-NextCart/');
require_once __DIR__ . '/../../auth_guard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
</head>
<body>

<h2>Add New Product</h2>
<a href="/git/Project-NextCart/seller/controllers/ProductController.php?action=list">Back to Products</a>

<?php if (!empty($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data"
      action="/git/Project-NextCart/seller/controllers/ProductController.php?action=add">

    <div>
        <label>Product Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
    </div>

    <div>
        <label>Price (BDT)</label>
        <input type="number" name="price" step="0.01" min="0"
               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
    </div>

    <div>
        <label>Stock Quantity</label>
        <input type="number" name="stock_qty" min="0"
               value="<?= htmlspecialchars($_POST['stock_qty'] ?? '') ?>" required>
    </div>

    <div>
        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select a category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"
                    <?= (($_POST['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Primary Image <span style="color:red;">*</span></label>
        <input type="file" name="primary_image" accept="image/*" required>
    </div>

    <div>
        <label>Additional Images (max 4)</label>
        <input type="file" name="additional_images[]" accept="image/*" multiple>
    </div>

    <button type="submit">Add Product</button>
</form>

</body>
</html>