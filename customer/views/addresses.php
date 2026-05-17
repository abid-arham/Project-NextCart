<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../models/AddressModel.php';

$model = new AddressModel($conn);
$customerId = current_customer_id();
$addresses = $model->getAddresses($customerId);
$zones = $model->getZones();

$editId = (int)($_GET['edit_id'] ?? 0);
$editing = null;
if ($editId > 0) {
    foreach ($addresses as $addr) {
        if ((int)$addr['id'] === $editId) {
            $editing = $addr;
            break;
        }
    }
}

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Addresses</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Shipping Addresses</h1>
        <?php if ($msg === 'added'): ?><div class="alert-success">Address added.</div><?php endif; ?>
        <?php if ($msg === 'updated'): ?><div class="alert-success">Address updated.</div><?php endif; ?>
        <?php if ($msg === 'deleted'): ?><div class="alert-success">Address removed.</div><?php endif; ?>
        <?php if ($msg === 'default'): ?><div class="alert-success">Default address updated.</div><?php endif; ?>
        <?php if ($error === 'invalid'): ?><div class="alert-danger">Please fill all required fields.</div><?php endif; ?>

        <?php if (empty($addresses)): ?>
            <p>No addresses found. Add a shipping address below.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($addresses as $address): ?>
                    <li>
                        <strong><?= htmlspecialchars($address['label']) ?><?= $address['is_default'] ? ' (Default)' : '' ?></strong><br>
                        <?= htmlspecialchars($address['address_line']) ?><br>
                        <?= htmlspecialchars($address['city']) ?>
                        <?php if (!empty($address['zone_name'])): ?>
                            (<?= htmlspecialchars($address['zone_name']) ?>)
                        <?php endif; ?>
                        <br>
                        <a href="addresses.php?edit_id=<?= (int)$address['id'] ?>">Edit</a> |
                        <a href="../controllers/AddressController.php?action=delete&id=<?= (int)$address['id'] ?>">Delete</a>
                        <?php if (!$address['is_default']): ?>
                            | <a href="../controllers/AddressController.php?action=set_default&id=<?= (int)$address['id'] ?>">Set Default</a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2><?= $editing ? 'Edit Address' : 'Add Address' ?></h2>
        <form method="POST" action="../controllers/AddressController.php" class="form-grid">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="address_id" value="<?= (int)($editing['id'] ?? 0) ?>">
            <label>Label</label>
            <input type="text" name="label" value="<?= htmlspecialchars($editing['label'] ?? '') ?>" required>
            <label>Address Line</label>
            <input type="text" name="address_line" value="<?= htmlspecialchars($editing['address_line'] ?? '') ?>" required>
            <label>City</label>
            <input type="text" name="city" value="<?= htmlspecialchars($editing['city'] ?? '') ?>" required>
            <label>Zone</label>
            <select name="zone_id" required>
                <option value="0">Select zone</option>
                <?php foreach ($zones as $zone): ?>
                    <option value="<?= (int)$zone['id'] ?>" <?= (int)($editing['zone_id'] ?? 0) === (int)$zone['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($zone['zone_name']) ?> (Fee: $<?= number_format((float)$zone['delivery_fee'], 2) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <label>
                <input type="checkbox" name="is_default" value="1" <?= !empty($editing['is_default']) || empty($addresses) ? 'checked' : '' ?>>
                Set as default
            </label>
            <button type="submit"><?= $editing ? 'Update Address' : 'Add Address' ?></button>
        </form>
    </div>
</div>
</body>
</html>
