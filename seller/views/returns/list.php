<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Return Requests</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/returns.css">
</head>
<body>

<h2>Return Requests</h2>
<a href="/git/Project-NextCart/seller/views/dashboard.php">Dashboard</a>

<?php if (empty($returns)): ?>
    <p>No return requests found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Request ID</th>
                <th>Product</th>
                <th>Customer</th>
                <th>Qty</th>
                <th>Amount</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($returns as $return): ?>
            <tr>
                <td>#<?= $return['id'] ?></td>
                <td><?= htmlspecialchars($return['product_name']) ?></td>
                <td><?= htmlspecialchars($return['customer_name']) ?></td>
                <td><?= $return['quantity'] ?></td>
                <td>৳<?= number_format($return['quantity'] * $return['unit_price'], 2) ?></td>
                <td><?= htmlspecialchars($return['reason']) ?></td>
                <td>
                    <?php if ($return['status'] === 'pending'): ?>
                        <span style="color: orange;">Pending</span>
                    <?php elseif ($return['status'] === 'approved'): ?>
                        <span style="color: green;">Approved</span>
                    <?php elseif ($return['status'] === 'rejected'): ?>
                        <span style="color: red;">Rejected</span>
                    <?php else: ?>
                        <span><?= $return['status'] ?></span>
                    <?php endif; ?>
                </td>
                <td><?= date('d M Y', strtotime($return['created_at'])) ?></td>
                <td>
                    <?php if ($return['status'] === 'pending'): ?>
                        <form method="POST"
                              action="/git/Project-NextCart/seller/controllers/ReturnController.php?action=update">
                            <input type="hidden" name="return_id" value="<?= $return['id'] ?>">
                            <button type="submit" name="status" value="approved"
                                    style="color: green;">Approve</button>
                            <button type="submit" name="status" value="rejected"
                                    style="color: red;">Reject</button>
                        </form>
                    <?php else: ?>
                        <span style="color: gray;">No action needed</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>