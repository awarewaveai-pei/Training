<?php
require_once __DIR__ . '/includes/init.php';

$user = $_SESSION['user'] ?? null;
if (!is_array($user) || !isset($user['id'])) {
    flash('請先登入會員，再查看訂單。');
    redirect('login.php');
}

$number = $_GET['number'] ?? '';
if (!is_string($number) || !preg_match('/^MORI-[0-9]{8}-[A-F0-9]{8}$/D', $number)) {
    http_response_code(404);
    exit('找不到此訂單。');
}

try {
    $pdo = database();
    $statement = $pdo->prepare(
        'SELECT order_number, customer_name, customer_email, phone, shipping_address,
                payment_method, subtotal, shipping_fee, total, status, created_at
         FROM orders
         WHERE order_number = :order_number AND user_id = :user_id
         LIMIT 1'
    );
    $statement->execute([
        'order_number' => $number,
        'user_id' => (int) $user['id'],
    ]);
    $order = $statement->fetch();
    if (!$order) {
        http_response_code(404);
        exit('找不到此訂單。');
    }

    $itemStatement = $pdo->prepare(
        'SELECT product_name, unit_price, quantity, subtotal
         FROM order_items
         WHERE order_id = (
             SELECT id FROM orders WHERE order_number = :order_number AND user_id = :user_id
         )
         ORDER BY id'
    );
    $itemStatement->execute([
        'order_number' => $number,
        'user_id' => (int) $user['id'],
    ]);
    $items = $itemStatement->fetchAll();
} catch (PDOException $error) {
    error_log('Website order lookup database error: ' . $error->getMessage());
    http_response_code(500);
    exit('目前無法載入訂單，請稍後再試。');
} catch (RuntimeException $error) {
    error_log('Website order lookup configuration error: ' . $error->getMessage());
    http_response_code(500);
    exit('目前無法載入訂單，請稍後再試。');
}

$pageTitle = '訂單確認';
$activePage = 'member';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="order-page">
    <?php if ($message = get_flash()): ?>
        <div class="notice notice-info" role="status"><?= h($message) ?></div>
    <?php endif; ?>
    <section class="order-confirmation">
        <p class="eyebrow">ORDER RECEIVED</p>
        <h1>訂單已成立</h1>
        <p>感謝訂購，訂單資料已成功保存。</p>
        <dl class="order-details">
            <div><dt>訂單編號</dt><dd><?= h($order['order_number']) ?></dd></div>
            <div><dt>收件人</dt><dd><?= h($order['customer_name']) ?></dd></div>
            <div><dt>聯絡電話</dt><dd><?= h($order['phone']) ?></dd></div>
            <div><dt>收件地址</dt><dd><?= h($order['shipping_address']) ?></dd></div>
            <div><dt>付款方式</dt><dd>貨到付款</dd></div>
        </dl>
        <div class="order-lines">
            <?php foreach ($items as $item): ?>
                <div><span><?= h($item['product_name']) ?> × <?= h((string) $item['quantity']) ?></span><strong>NT$ <?= number_format($item['subtotal']) ?></strong></div>
            <?php endforeach; ?>
            <div><span>商品小計</span><strong>NT$ <?= number_format($order['subtotal']) ?></strong></div>
            <div><span>運費</span><strong>NT$ <?= number_format($order['shipping_fee']) ?></strong></div>
            <div class="order-total"><span>應付金額</span><strong>NT$ <?= number_format($order['total']) ?></strong></div>
        </div>
        <a class="button button-dark" href="index.php">返回首頁</a>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
