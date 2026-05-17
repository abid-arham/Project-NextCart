<?php
include("db.php");
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $password === '') {
        $errors[] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();
        if ($result->num_rows > 0) {
            $errors[] = 'Email already exists.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer';
            $profile_pic = 'default.png';
            $is_active = 1;
            $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, phone, role, profile_pic, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssssi', $name, $email, $hashedPassword, $phone, $role, $profile_pic, $is_active);
            if ($stmt->execute()) {
                header('Location: login.php?registered=1');
                exit();
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customer Registration</title>
</head>
<body>
<h2>Customer Registration</h2>
<?php if (!empty($errors)): ?>
    <div style="color:red;"><ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form method="POST">
    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"><br><br>
    <label>Email</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"><br><br>
    <label>Phone</label><br>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"><br><br>
    <label>Password</label><br>
    <input type="password" name="password"><br><br>
    <button type="submit">Register</button>
</form>
<br>
<a href="login.php">Already have an account?</a>
</body>
</html>