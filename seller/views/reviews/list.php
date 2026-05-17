<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Reviews</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/reviews.css">
</head>
<body>

<h2>Product Reviews</h2>
<a href="/git/Project-NextCart/seller/views/dashboard.php">Dashboard</a>

<?php if (empty($reviews)): ?>
    <p>No reviews yet.</p>
<?php else: ?>
    <?php foreach ($reviews as $review): ?>
    <div style="border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 5px;">

        <div>
            <strong>Product:</strong> <?= htmlspecialchars($review['product_name']) ?>
            &nbsp;|&nbsp;
            <strong>Customer:</strong> <?= htmlspecialchars($review['customer_name']) ?>
            &nbsp;|&nbsp;
            <strong>Rating:</strong>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <?= $i <= $review['rating'] ? '⭐' : '☆' ?>
            <?php endfor; ?>
            &nbsp;|&nbsp;
            <strong>Date:</strong> <?= date('d M Y', strtotime($review['created_at'])) ?>
        </div>

        <div style="margin: 8px 0;">
            <strong>Review:</strong> <?= htmlspecialchars($review['review_text']) ?>
        </div>

        <?php if (!empty($review['seller_reply'])): ?>
            <div style="background: #f0f8ff; padding: 8px; border-left: 3px solid #007bff; margin: 8px 0;">
                <strong>Your Reply:</strong> <?= htmlspecialchars($review['seller_reply']) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="/git/Project-NextCart/seller/controllers/ReviewController.php?action=reply">
            <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
            <textarea name="reply" rows="2" style="width: 100%;" placeholder="<?= !empty($review['seller_reply']) ? 'Update your reply...' : 'Write a reply...' ?>"><?= htmlspecialchars($review['seller_reply'] ?? '') ?></textarea>
            <button type="submit">
                <?= !empty($review['seller_reply']) ? 'Update Reply' : 'Reply' ?>
            </button>
        </form>

    </div>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>