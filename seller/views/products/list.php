<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Products</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
</head>
<body>

<h2>My Products</h2>
<a href="/git/Project-NextCart/seller/controllers/ProductController.php?action=add">+ Add New Product</a>
<a href="/git/Project-NextCart/seller/views/dashboard.php">Dashboard</a>

<?php if (!empty($_GET['error'])): ?>
    <p style="color: red;"><?= htmlspecialchars($_GET['error']) ?></p>
<?php endif; ?>

<?php if (!empty($low_stock)): ?>
    <div style="background: #fff3cd; padding: 10px; margin: 10px 0; border: 1px solid #ffc107;">
        <strong>Low Stock Alert!</strong> The following products are running low:
        <?php foreach ($low_stock as $ls): ?>
            <span><?= htmlspecialchars($ls['name']) ?> (<?= $ls['stock_qty'] ?> left)</span>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (empty($products)): ?>
    <p>No products yet. Add your first product!</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td>
                    <?php if ($product['primary_image_path']): ?>
                        <img src="/git/Project-NextCart/<?= htmlspecialchars($product['primary_image_path']) ?>"
                        width="60" height="60" style="object-fit:cover;"
                        onerror="this.src='/git/Project-NextCart/uploads/placeholder.jpg'">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= htmlspecialchars($product['category_name']) ?></td>
                <td>৳<?= number_format($product['price'], 2) ?></td>
                <td>
                    <form method="POST"
                          action="/git/Project-NextCart/seller/controllers/ProductController.php?action=update_stock"
                          style="display: flex; gap: 4px; align-items: center;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="number" name="stock_qty" value="<?= $product['stock_qty'] ?>"
                               min="0" style="width: 60px;">
                        <button type="submit">Update</button>
                    </form>
                </td>
                <td><?= $product['is_available'] ? 'Active' : 'Hidden' ?></td>
                <td>
                    <a href="/git/Project-NextCart/seller/controllers/ProductController.php?action=edit&id=<?= $product['id'] ?>">
                        Edit
                    </a>
                    |
                    <a href="/git/Project-NextCart/seller/controllers/ProductController.php?action=toggle&id=<?= $product['id'] ?>">
                        <?= $product['is_available'] ? 'Hide' : 'Show' ?>
                    </a>
                    |
                    <a href="/git/Project-NextCart/seller/controllers/ProductController.php?action=delete&id=<?= $product['id'] ?>"
                       onclick="return confirm('Are you sure you want to delete this product?')">
                        Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>


