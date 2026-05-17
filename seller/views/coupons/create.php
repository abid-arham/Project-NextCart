<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Coupon</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/coupons.css">
</head>
<body>

<h2>Create New Coupon</h2>
<a href="/git/Project-NextCart/seller/controllers/CouponController.php?action=list">Back to Coupons</a>

<?php if (!empty($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST"
      action="/git/Project-NextCart/seller/controllers/CouponController.php?action=create">

    <div>
        <label>Coupon Code (e.g. SAVE20)</label>
        <input type="text" name="code"
               value="<?= htmlspecialchars($_POST['code'] ?? '') ?>"
               placeholder="SAVE20" required>
    </div>

    <div>
        <label>Discount Percentage (%)</label>
        <input type="number" name="discount_pct" min="1" max="100" step="0.01"
               value="<?= htmlspecialchars($_POST['discount_pct'] ?? '') ?>" required>
    </div>

    <div>
        <label>Maximum Uses</label>
        <input type="number" name="max_uses" min="1"
               value="<?= htmlspecialchars($_POST['max_uses'] ?? '') ?>" required>
    </div>

    <div>
        <label>Expiry Date</label>
        <input type="date" name="valid_until"
               min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
               value="<?= htmlspecialchars($_POST['valid_until'] ?? '') ?>" required>
    </div>

    <button type="submit">Create Coupon</button>
</form>

</body>
</html>