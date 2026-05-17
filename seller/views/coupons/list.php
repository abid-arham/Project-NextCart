<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Coupons</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/coupons.css">
</head>
<body>

<h2>My Coupons</h2>
<a href="/git/Project-NextCart/seller/views/dashboard.php">Dashboard</a> |
<a href="/git/Project-NextCart/seller/controllers/CouponController.php?action=create">+ Create Coupon</a>

<?php if (empty($coupons)): ?>
    <p>No coupons yet.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Code</th>
                <th>Discount</th>
                <th>Max Uses</th>
                <th>Used</th>
                <th>Expiry</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($coupons as $coupon): ?>
            <tr>
                <td><strong><?= htmlspecialchars($coupon['code']) ?></strong></td>
                <td><?= $coupon['discount_pct'] ?>%</td>
                <td><?= $coupon['max_uses'] ?></td>
                <td><?= $coupon['uses_count'] ?></td>
                <td><?= date('d M Y', strtotime($coupon['valid_until'])) ?></td>
                <td>
                    <?php if ($coupon['is_active']): ?>
                        <span style="color: green;">Active</span>
                    <?php else: ?>
                        <span style="color: red;">Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/git/Project-NextCart/seller/controllers/CouponController.php?action=toggle&id=<?= $coupon['id'] ?>">
                        <?= $coupon['is_active'] ? 'Deactivate' : 'Activate' ?>
                    </a>
                    |
                    <a href="/git/Project-NextCart/seller/controllers/CouponController.php?action=delete&id=<?= $coupon['id'] ?>"
                       onclick="return confirm('Delete this coupon?')">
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