<?php
require_once __DIR__ . '/includes/init.php';
$user = require_member();
$avatarInitial = preg_match('/^./us', $user['name'], $initialMatch) ? $initialMatch[0] : '日';

$pageTitle = '會員中心';
$activePage = 'member';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="member-page">
    <section class="member-welcome">
        <p class="eyebrow">YOUR ACCOUNT</p>
        <h1>你好，<?= h($user['name']) ?>。</h1>
        <p>歡迎回到森息，這裡是你的會員中心。</p>
    </section>
    <?php if ($message = get_flash()): ?>
        <div class="notice notice-info" role="status"><?= h($message) ?></div>
    <?php endif; ?>
    <section class="member-card">
        <div class="member-card-heading">
            <span class="member-avatar" aria-hidden="true"><?= h($avatarInitial) ?></span>
            <div><p class="eyebrow">MEMBER PROFILE</p><h2>會員資料</h2></div>
            <span class="member-status"><i aria-hidden="true"></i> 已登入</span>
        </div>
        <dl class="member-details">
            <div><dt>姓名</dt><dd><?= h($user['name']) ?></dd></div>
            <div><dt>電子郵件</dt><dd><?= h($user['email']) ?></dd></div>
            <div><dt>登入時間</dt><dd><time datetime="<?= h($user['login_at'] ?? '') ?>"><?= h($user['login_at'] ?? '—') ?></time></dd></div>
        </dl>
        <a class="button button-outline" href="cart.php">查看我的購物袋 <span aria-hidden="true">→</span></a>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>