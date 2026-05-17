<?php
include("common.php");
require_customer_login();
$user_id = $_SESSION['user_id'];
$message = '';
$action = $_GET['action'] ?? '';
$edit_id = intval($_GET['edit_id'] ?? 0);

if ($action === 'delete' && intval($_GET['id'] ?? 0) > 0) {
    $stmt = $conn->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $_GET['id'], $user_id);
    $stmt->execute();
    $message = 'Address removed.';
}

if ($action === 'set_default' && intval($_GET['id'] ?? 0) > 0) {
    $stmt = $conn->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt = $conn->prepare("UPDATE addresses SET is_default = 1 WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $_GET['id'], $user_id);
    $stmt->execute();
    $message = 'Default address updated.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $label = trim($_POST['label'] ?? '');
    $address_line1 = trim($_POST['address_line1'] ?? '');
    $address_line2 = trim($_POST['address_line2'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $default_flag = isset($_POST['is_default']) ? 1 : 0;

    if ($label === '' || $address_line1 === '' || $city === '' || $state === '' || $country === '' || $zip === '') {
        $message = 'Please fill all required address fields.';
    } else {
        if ($default_flag) {
            $reset = $conn->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?");
            $reset->bind_param('i', $user_id);
            $reset->execute();
        }
        if ($edit_id > 0) {
            $stmt = $conn->prepare("UPDATE addresses SET label = ?, address_line1 = ?, address_line2 = ?, city = ?, state = ?, country = ?, zip = ?, is_default = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param('sssssssiii', $label, $address_line1, $address_line2, $city, $state, $country, $zip, $default_flag, $edit_id, $user_id);
            $stmt->execute();
            $message = 'Address updated.';
        } else {
            $stmt = $conn->prepare("INSERT INTO addresses (user_id, label, address_line1, address_line2, city, state, country, zip, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('isssssssi', $user_id, $label, $address_line1, $address_line2, $city, $state, $country, $zip, $default_flag);
            $stmt->execute();
            $message = 'New address added.';
        }
        header('Location: addresses.php');
        exit();
    }
}

$addresses = [];
$stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $addresses[] = $row;
}

$editing = null;
if ($edit_id > 0) {
    foreach ($addresses as $addr) {
        if ($addr['id'] === $edit_id) {
            $editing = $addr;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Addresses</title>
</head>
<body>
<p><a href="dashboard.php">Dashboard</a> | <a href="checkout.php">Checkout</a></p>
<h1>Shipping Addresses</h1>
<?php if ($message): ?><p style="color:green;"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<?php if (empty($addresses)): ?>
    <p>No addresses found. Add a shipping address below.</p>
<?php else: ?>
    <ul>
        <?php foreach ($addresses as $address): ?>
            <li>
                <strong><?php echo htmlspecialchars($address['label']); ?><?php echo $address['is_default'] ? ' (Default)' : ''; ?></strong><br>
                <?php echo htmlspecialchars($address['address_line1']); ?>
                <?php echo $address['address_line2'] ? ', ' . htmlspecialchars($address['address_line2']) : ''; ?><br>
                <?php echo htmlspecialchars($address['city']); ?>, <?php echo htmlspecialchars($address['state']); ?>, <?php echo htmlspecialchars($address['country']); ?> <?php echo htmlspecialchars($address['zip']); ?><br>
                <a href="addresses.php?edit_id=<?php echo intval($address['id']); ?>">Edit</a> |
                <a href="addresses.php?action=delete&id=<?php echo intval($address['id']); ?>">Delete</a>
                <?php if (!$address['is_default']): ?>
                    | <a href="addresses.php?action=set_default&id=<?php echo intval($address['id']); ?>">Set Default</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2><?php echo $editing ? 'Edit Address' : 'Add Address'; ?></h2>
<form method="POST">
    <label>Label</label><br>
    <input type="text" name="label" value="<?php echo htmlspecialchars($editing['label'] ?? ''); ?>"><br><br>
    <label>Address Line 1</label><br>
    <input type="text" name="address_line1" value="<?php echo htmlspecialchars($editing['address_line1'] ?? ''); ?>"><br><br>
    <label>Address Line 2</label><br>
    <input type="text" name="address_line2" value="<?php echo htmlspecialchars($editing['address_line2'] ?? ''); ?>"><br><br>
    <label>City</label><br>
    <input type="text" name="city" value="<?php echo htmlspecialchars($editing['city'] ?? ''); ?>"><br><br>
    <label>State</label><br>
    <input type="text" name="state" value="<?php echo htmlspecialchars($editing['state'] ?? ''); ?>"><br><br>
    <label>Country</label><br>
    <input type="text" name="country" value="<?php echo htmlspecialchars($editing['country'] ?? ''); ?>"><br><br>
    <label>ZIP</label><br>
    <input type="text" name="zip" value="<?php echo htmlspecialchars($editing['zip'] ?? ''); ?>"><br><br>
    <label><input type="checkbox" name="is_default" value="1" <?php echo (!empty($editing['is_default']) || empty($addresses)) ? 'checked' : ''; ?>> Set as default</label><br><br>
    <button type="submit"><?php echo $editing ? 'Update Address' : 'Add Address'; ?></button>
</form>
</body>
</html>