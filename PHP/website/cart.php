<?php
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $submittedAction = $_POST['action'] ?? '';
    $submittedProductId = $_POST['product_id'] ?? '';
    $action = is_string($submittedAction) ? $submittedAction : '';
    $productId = is_string($submittedProductId) ? $submittedProductId : '';
    $catalog = products();

    if ($action === 'add' && isset($catalog[$productId])) {
        $cart = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
        $cart[$productId] = min(99, (int) ($cart[$productId] ?? 0) + 1);
        $_SESSION['cart'] = $cart;
        flash('商品已加入購物袋。');
    } elseif ($action === 'update' && isset($catalog[$productId])) {
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        if ($quantity === false || $quantity < 0 || $quantity > 99) {
            flash('數量須介於 0 至 99。');
        } else {
            $cart = $_SESSION['cart'] ?? [];
            if ($quantity === 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId] = $quantity;
            }
            $_SESSION['cart'] = $cart;
            flash('購物袋已更新。');
        }
    } else {
        http_response_code(400);
        exit('無效的購物袋操作。');
    }

    redirect('cart.php');
}

$pageTitle = '購物袋';
$activePage = 'cart';
$summary = cart_summary();
$items = $summary['items'];
$total = $summary['subtotal'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="cart-page">
    <div class="section-heading cart-heading">
        <div><p class="eyebrow">YOUR SELECTION</p><h1>購物袋</h1></div>
        <a class="text-link" href="index.php#products">繼續逛逛 <span aria-hidden="true">→</span></a>
    </div>
    <?php if ($message = get_flash()): ?>
        <div class="notice notice-info" role="status"><?= h($message) ?></div>
    <?php endif; ?>
    <?php if ($items === []): ?>
        <section class="empty-state">
            <span aria-hidden="true">○</span>
            <h2>購物袋還是空的</h2>
            <p>去看看人氣精油，找到喜歡的植物香氣。</p>
            <a class="button button-dark" href="index.php#products">探索精油</a>
        </section>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <?php foreach ($items as $item): ?>
                    <article class="cart-item">
                        <div class="cart-item-art"><img src="<?= h($item['image']) ?>" alt=""></div>
                        <div class="cart-item-info">
                            <p class="product-category"><?= h($item['category']) ?></p>
                            <h2><?= h($item['name']) ?></h2>
                            <p>NT$ <?= number_format($item['price']) ?></p>
                            <form class="quantity-form" action="cart.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?= h($item['id']) ?>">
                                <label for="quantity-<?= h($item['id']) ?>">數量</label>
                                <input id="quantity-<?= h($item['id']) ?>" name="quantity" type="number" min="0" max="99" value="<?= h((string) $item['quantity']) ?>">
                                <button class="text-link" type="submit">更新</button>
                            </form>
                        </div>
                        <strong class="cart-subtotal">NT$ <?= number_format($item['subtotal']) ?></strong>
                    </article>
                <?php endforeach; ?>
            </div>
            <aside class="cart-summary">
                <h2>訂單摘要</h2>
                <div><span>商品小計</span><strong>NT$ <?= number_format($total) ?></strong></div>
                <div><span>運費</span><strong>結帳時計算</strong></div>
                <hr>
                <a class="button button-dark button-full" href="checkout.php">前往結帳 <span aria-hidden="true">→</span></a>
                <p>運費與付款方式將於結帳頁確認。</p>
            </aside>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
