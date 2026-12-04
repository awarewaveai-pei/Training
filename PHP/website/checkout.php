<?php
require_once __DIR__ . '/includes/init.php';

$user = $_SESSION['user'] ?? null;
if (!is_array($user) || !isset($user['id'], $user['name'], $user['email'])) {
    flash('請先登入會員，再進行結帳。');
    redirect('login.php');
}

$summary = cart_summary();
if ($summary['items'] === []) {
    flash('購物袋目前沒有商品。');
    redirect('cart.php');
}

$errors = [];
$name = $user['name'];
$phone = '';
$address = '';
$paymentMethod = 'cod';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $submittedName = $_POST['name'] ?? '';
    $submittedPhone = $_POST['phone'] ?? '';
    $submittedAddress = $_POST['address'] ?? '';
    $submittedPaymentMethod = $_POST['payment_method'] ?? '';
    $name = is_string($submittedName) ? trim($submittedName) : '';
    $phone = is_string($submittedPhone) ? trim($submittedPhone) : '';
    $address = is_string($submittedAddress) ? trim($submittedAddress) : '';
    $paymentMethod = is_string($submittedPaymentMethod) ? $submittedPaymentMethod : '';

    if ($name === '' || strlen($name) > 100) {
        $errors[] = '請輸入收件人姓名。';
    }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/D', $phone)) {
        $errors[] = '請輸入有效的聯絡電話。';
    }
    if ($address === '' || strlen($address) > 300) {
        $errors[] = '請輸入有效的收件地址。';
    }
    if ($paymentMethod !== 'cod') {
        $errors[] = '請選擇有效的付款方式。';
    }

    if ($errors === []) {
        $pdo = null;
        try {
            $pdo = database();
            $subtotal = $summary['subtotal'];
            $shippingFee = shipping_fee();
            $orderNumber = 'MORI-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));

            $pdo->beginTransaction();
            $orderStatement = $pdo->prepare(
                'INSERT INTO orders (
                    order_number, user_id, customer_name, customer_email, phone,
                    shipping_address, payment_method, subtotal, shipping_fee, total
                ) VALUES (
                    :order_number, :user_id, :customer_name, :customer_email, :phone,
                    :shipping_address, :payment_method, :subtotal, :shipping_fee, :total
                )'
            );
            $orderStatement->execute([
                'order_number' => $orderNumber,
                'user_id' => (int) $user['id'],
                'customer_name' => $name,
                'customer_email' => $user['email'],
                'phone' => $phone,
                'shipping_address' => $address,
                'payment_method' => $paymentMethod,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $itemStatement = $pdo->prepare(
                'INSERT INTO order_items (
                    order_id, product_id, product_name, unit_price, quantity, subtotal
                ) VALUES (
                    :order_id, :product_id, :product_name, :unit_price, :quantity, :subtotal
                )'
            );
            foreach ($summary['items'] as $item) {
                $itemStatement->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);
            flash('訂單已成立，訂單編號：' . $orderNumber);
            redirect('order.php?number=' . rawurlencode($orderNumber));
        } catch (PDOException $error) {
            if ($pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Website checkout database error: ' . $error->getMessage());
            $errors[] = '目前無法建立訂單，請稍後再試。';
        } catch (RuntimeException $error) {
            if ($pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Website checkout configuration error: ' . $error->getMessage());
            $errors[] = '目前無法建立訂單，請稍後再試。';
        }
    }
}

$pageTitle = '結帳';
$activePage = 'cart';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="checkout-page">
    <div class="section-heading">
        <div><p class="eyebrow">SECURE CHECKOUT</p><h1>結帳</h1></div>
        <a class="text-link" href="cart.php">返回購物袋</a>
    </div>

    <?php foreach ($errors as $error): ?>
        <div class="notice notice-error" role="alert"><?= h($error) ?></div>
    <?php endforeach; ?>

    <div class="checkout-layout">
        <section class="checkout-panel">
            <h2>收件資料</h2>
            <p class="checkout-email">訂單通知將寄至 <?= h($user['email']) ?></p>
            <form class="account-form checkout-form" method="post" action="checkout.php">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <label for="checkout-name">收件人姓名</label>
                <input id="checkout-name" name="name" type="text" autocomplete="name" maxlength="100" value="<?= h($name) ?>" required>
                <label for="checkout-phone">聯絡電話</label>
                <input id="checkout-phone" name="phone" type="tel" autocomplete="tel" maxlength="20" value="<?= h($phone) ?>" required>
                <label for="checkout-address">收件地址</label>
                <textarea id="checkout-address" name="address" autocomplete="street-address" maxlength="300" rows="3" required><?= h($address) ?></textarea>

                <fieldset class="payment-options">
                    <legend>付款方式</legend>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" <?= $paymentMethod === 'cod' ? 'checked' : '' ?>>
                        <span><strong>貨到付款</strong><small>示範付款方式，尚未串接線上金流</small></span>
                    </label>
                </fieldset>

                <button class="button button-dark button-full" type="submit">確認訂單 <span aria-hidden="true">→</span></button>
            </form>
        </section>

        <aside class="checkout-summary">
            <h2>訂單摘要</h2>
            <?php foreach ($summary['items'] as $item): ?>
                <div class="checkout-product">
                    <img src="<?= h($item['image']) ?>" alt="">
                    <div><strong><?= h($item['name']) ?></strong><span>數量 <?= h((string) $item['quantity']) ?></span></div>
                    <b>NT$ <?= number_format($item['subtotal']) ?></b>
                </div>
            <?php endforeach; ?>
            <div class="checkout-totals">
                <div><span>商品小計</span><strong>NT$ <?= number_format($summary['subtotal']) ?></strong></div>
                <div><span>運費（示範設定）</span><strong>NT$ <?= number_format(shipping_fee()) ?></strong></div>
                <div class="checkout-grand-total"><span>應付金額</span><strong>NT$ <?= number_format($summary['subtotal'] + shipping_fee()) ?></strong></div>
            </div>
            <p>請依商品標示使用精油，訂單成立後將建立訂單紀錄。</p>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
