<?php
$currentUser = $_SESSION['user'] ?? null;
$activePage = $activePage ?? '';

// 選單名稱、網址和順序集中在這裡管理。
$navItems = [
    'home' => ['label' => '回首頁', 'url' => 'index.php'],
    'about' => ['label' => '關於我們', 'url' => 'about.php'],
    'contact' => ['label' => '聯絡我們', 'url' => 'contact.php'],
];
if (is_array($currentUser)) {
    $navItems['member'] = ['label' => '會員中心', 'url' => 'member.php'];
} else {
    $navItems['login'] = ['label' => '登入', 'url' => 'login.php'];
    $navItems['register'] = ['label' => '註冊', 'url' => 'register.php'];
}
$navItems['cart'] = ['label' => '購物袋', 'url' => 'cart.php'];
?>
<header class="site-header">
    <a class="brand" href="index.php" aria-label="森息有機精油首頁">
        <span class="brand-mark" aria-hidden="true">森</span>
        <span>森息有機精油<small>BOTANICAL ESSENTIALS</small></span>
    </a>
    <nav class="main-nav" aria-label="主要導覽">
        <?php foreach ($navItems as $key => $item): ?>
            <a class="<?= $key === 'cart' ? 'nav-cart ' : '' ?><?= $activePage === $key ? 'is-active' : '' ?>" href="<?= h($item['url']) ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>>
                <?= h($item['label']) ?>
                <?php if ($key === 'cart'): ?><span><?= cart_item_count() ?></span><?php endif; ?>
            </a>
        <?php endforeach; ?>
        <?php if (is_array($currentUser)): ?>
            <form class="nav-logout" action="logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <button type="submit">登出</button>
            </form>
        <?php endif; ?>
    </nav>
</header>
