<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Registration</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
</head>
<body>

<h2>Register as a Seller</h2>

<?php if (!empty($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" action="../controllers/AuthController.php">
    <div>
        <label>Full Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
    </div>
    <div>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    </div>
    <div>
        <label>Password</label>
        <input type="password" name="password" required>
    </div>
    <div>
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
    </div>
    <div>
        <label>Shop Name</label>
        <input type="text" name="shop_name" value="<?= htmlspecialchars($_POST['shop_name'] ?? '') ?>" required>
    </div>
    <div>
        <label>Shop Description</label>
        <textarea name="shop_description"><?= htmlspecialchars($_POST['shop_description'] ?? '') ?></textarea>
    </div>
    <div>
        <label>Address</label>
        <textarea name="address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
    </div>
    <div>
        <label>Shop Logo</label>
        <input type="file" name="shop_logo" accept="image/*">
    </div>
    <button type="submit">Submit Registration</button>
</form>

<p>Already registered? <a href="/git/Project-NextCart/login.php">Login here</a></p>

</body>
</html>