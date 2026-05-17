<?php

session_start();
$errors = $_SESSION['register_errors'] ?? [];
$form = $_SESSION['register_form'] ?? [];
unset($_SESSION['register_errors'], $_SESSION['register_form']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Customer Registration</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="POST" action="../controllers/RegisterController.php" class="form-grid">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($form['name'] ?? '') ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($form['email'] ?? '') ?>" required>
            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($form['phone'] ?? '') ?>" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit">Register</button>
        </form>
        <p><a href="../../login.php">Back to Login</a></p>
    </div>
</div>
</body>
</html>
