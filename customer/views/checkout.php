<?php

require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../controllers/CartHelper.php';
require_once __DIR__ . '/../models/AddressModel.php';
require_once __DIR__ . '/../models/CouponModel.php';

$customerId = current_customer_id();
$items = get_cart_items();
if (empty($items)) {
    header('Location: cart.php?error=empty');
    exit;
}

$addressModel = new AddressModel($conn);
$couponModel = new CouponModel($conn);
$addresses = $addressModel->getAddresses($customerId);
$defaultAddress = $addressModel->getDefaultAddress($customerId);

$formData = $_SESSION['checkout_form'] ?? [];
$errors = $_SESSION['checkout_errors'] ?? [];
unset($_SESSION['checkout_form'], $_SESSION['checkout_errors']);

$selectedAddressId = (int)($formData['address_id'] ?? ($defaultAddress['id'] ?? 0));
$selectedAddress = $selectedAddressId ? $addressModel->getAddressById($selectedAddressId, $customerId) : null;
$couponCode = $formData['coupon_code'] ?? '';

$subtotal = calculate_cart_subtotal($items);
$shippingFee = (float)($selectedAddress['delivery_fee'] ?? 0);
$coupon = $couponCode !== '' ? $couponModel->loadCoupon($couponCode) : null;
$discount = $coupon ? $couponModel->calculateDiscount($subtotal, $coupon) : 0.00;
$total = round($subtotal + $shippingFee - $discount, 2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../../public/css/customer.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Checkout</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="../controllers/CheckoutController.php" class="form-grid">
            <div>
                <label>Shipping Address</label>
                <select name="address_id" required>
                    <option value="0">Select address</option>
                    <?php foreach ($addresses as $address): ?>
                        <option value="<?= (int)$address['id'] ?>" <?= $selectedAddressId === (int)$address['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($address['label'] . ' - ' . $address['address_line'] . ', ' . $address['city']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p><a href="addresses.php">Add or edit your shipping addresses</a></p>
            </div>

            <div>
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="">Select one</option>
                    <option value="cash_on_delivery" <?= ($formData['payment_method'] ?? '') === 'cash_on_delivery' ? 'selected' : '' ?>>Cash on Delivery</option>
                    <option value="card" <?= ($formData['payment_method'] ?? '') === 'card' ? 'selected' : '' ?>>Card</option>
                </select>
            </div>

            <div>
                <label>Coupon Code</label>
                <input type="text" id="coupon_code" name="coupon_code" value="<?= htmlspecialchars($couponCode) ?>">
                <button type="button" id="validateCoupon" class="btn-secondary">Validate</button>
                <span id="couponMessage"></span>
            </div>

            <div>
                <h2>Order Summary</h2>
                <ul>
                    <?php foreach ($items as $item): ?>
                        <li><?= htmlspecialchars($item['name']) ?> x <?= (int)$item['quantity'] ?> = $<?= number_format((float)$item['price'] * (int)$item['quantity'], 2) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Subtotal: $<?= number_format((float)$subtotal, 2) ?></p>
                <p>Delivery: $<?= number_format((float)$shippingFee, 2) ?></p>
                <p>Discount: $<?= number_format((float)$discount, 2) ?></p>
                <p><strong>Total: $<?= number_format((float)$total, 2) ?></strong></p>
            </div>

            <div>
                <button type="submit">Place Order</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('validateCoupon').addEventListener('click', function () {
    const code = document.getElementById('coupon_code').value.trim();
    if (!code) {
        document.getElementById('couponMessage').textContent = 'Enter a coupon code.';
        return;
    }
    fetch('../controllers/CouponController.php?code=' + encodeURIComponent(code) + '&subtotal=' + encodeURIComponent('<?= $subtotal ?>'))
        .then(response => response.json())
        .then(data => {
            document.getElementById('couponMessage').textContent = data.valid ? 'Coupon valid: ' + data.message : data.message;
        })
        .catch(() => document.getElementById('couponMessage').textContent = 'Unable to validate coupon.');
});
</script>
</body>
</html>
