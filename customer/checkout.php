<?php
require_once __DIR__ . '/../controllers/CustomerGuard.php';
require_customer_login();
require_once __DIR__ . '/../controllers/CartHelper.php';
require_once __DIR__ . '/../models/AddressModel.php';
require_once __DIR__ . '/../models/CouponModel.php';

$customerId   = current_customer_id();
$items        = get_cart_items();
if (empty($items)) { header('Location: cart.php?error=empty'); exit; }

$addressModel = new AddressModel($conn);
$couponModel  = new CouponModel($conn);
$addresses    = $addressModel->getAddresses($customerId);
$defaultAddr  = $addressModel->getDefaultAddress($customerId);

$formData          = $_SESSION['checkout_form'] ?? [];
$errors            = $_SESSION['checkout_errors'] ?? [];
unset($_SESSION['checkout_form'], $_SESSION['checkout_errors']);

$selectedAddressId = (int)($formData['address_id'] ?? ($defaultAddr['id'] ?? 0));
$selectedAddress   = $selectedAddressId ? $addressModel->getAddressById($selectedAddressId, $customerId) : null;
$couponCode        = $formData['coupon_code'] ?? '';

$subtotal    = calculate_cart_subtotal($items);
$shippingFee = (float)($selectedAddress['delivery_fee'] ?? 0);
$coupon      = $couponCode !== '' ? $couponModel->loadCoupon($couponCode) : null;
$discount    = $coupon ? $couponModel->calculateDiscount($subtotal, $coupon) : 0.00;
$total       = round($subtotal + $shippingFee - $discount, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../public/css/customer.css">
    <link rel="stylesheet" href="../public/css/customer-checkout.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/partials/nav.php'; ?>

    <div class="card">
        <h1>Checkout</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert-danger">
                <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="../controllers/CheckoutController.php">
            <div class="checkout-grid">

                <!-- Left: form fields -->
                <div class="form-grid">
                    <div>
                        <label>Shipping Address</label>
                        <select name="address_id" required>
                            <option value="0">Select address</option>
                            <?php foreach ($addresses as $address): ?>
                                <option value="<?= (int)$address['id'] ?>" <?= $selectedAddressId === (int)$address['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($address['label'] . ' — ' . $address['address_line'] . ', ' . $address['city']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small><a href="addresses.php">Manage addresses</a></small>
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
                        <div class="coupon-row">
                            <input type="text" id="coupon_code" name="coupon_code" value="<?= htmlspecialchars($couponCode) ?>" placeholder="Enter code">
                            <button type="button" id="validateCoupon" class="btn btn-secondary">Validate</button>
                        </div>
                        <span id="couponMessage"></span>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary">Place Order</button>
                    </div>
                </div>

                <!-- Right: order summary -->
                <div class="order-summary-card">
                    <h2>Order Summary</h2>
                    <?php foreach ($items as $item): ?>
                        <div class="summary-item">
                            <span><?= htmlspecialchars($item['name']) ?> x<?= (int)$item['quantity'] ?></span>
                            <span>৳<?= number_format((float)$item['price'] * (int)$item['quantity'], 2) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="summary-item"><span>Subtotal</span><span>৳<?= number_format($subtotal, 2) ?></span></div>
                    <div class="summary-item"><span>Delivery</span><span>৳<?= number_format($shippingFee, 2) ?></span></div>
                    <div class="summary-item"><span>Discount</span><span>- ৳<?= number_format($discount, 2) ?></span></div>
                    <div class="summary-total"><span>Total</span><span>৳<?= number_format($total, 2) ?></span></div>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('validateCoupon').addEventListener('click', function () {
    const code    = document.getElementById('coupon_code').value.trim();
    const msgEl   = document.getElementById('couponMessage');
    if (!code) { msgEl.textContent = 'Enter a coupon code.'; msgEl.className = 'invalid'; return; }
    fetch('../controllers/CouponController.php?code=' + encodeURIComponent(code) + '&subtotal=<?= $subtotal ?>')
        .then(r => r.json())
        .then(data => {
            msgEl.textContent = data.valid ? 'Valid: ' + data.message : data.message;
            msgEl.className   = data.valid ? 'valid' : 'invalid';
        })
        .catch(() => { msgEl.textContent = 'Unable to validate.'; msgEl.className = 'invalid'; });
});
</script>
</body>
</html>