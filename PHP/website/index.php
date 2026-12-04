<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = '有機精油，留一縷自然香氣';
$activePage = 'home';
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
?>
<main class="home-page">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">BOTANICAL ESSENTIALS</p>
            <h1>讓植物香氣，<br>安放日常。</h1>
            <p class="hero-description">以有機栽種植物為原料，依植物特性細緻萃取，將自然香氣帶進每一天。</p>
            <a class="button button-dark" href="#products">探索有機精油 <span aria-hidden="true">→</span></a>
        </div>
        <div class="hero-index">SLOW DOWN. BREATHE IN. <span>森息 · 植物日常</span></div>
    </section>

    <?php if ($message = get_flash()): ?>
        <div class="notice notice-info" role="status"><?= h($message) ?></div>
    <?php endif; ?>
    <section class="section" id="products">
        <div class="section-heading">
            <div>
                <p class="eyebrow">PLANT-BASED AROMA</p>
                <h2>找到屬於你的植物香氣。</h2>
            </div>
            <p>三款植物，三種日常節奏。<br>從喜歡的氣味，開始照顧自己。</p>
        </div>
        <div class="product-grid">
            <?php foreach (products() as $product): ?>
                <article class="product-card">
                    <div class="product-art">
                        <img src="<?= h($product['image']) ?>" alt="<?= h($product['alt']) ?>" loading="lazy">
                    </div>
                    <div class="product-info">
                        <div>
                            <p class="product-category"><?= h($product['category']) ?></p>
                            <h3><?= h($product['name']) ?></h3>
                            <p class="product-description"><?= h($product['description']) ?></p>
                        </div>
                        <p class="product-price">NT$ <?= number_format($product['price']) ?></p>
                    </div>
                    <form action="cart.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= h($product['id']) ?>">
                        <button class="button button-outline button-full" type="submit">加入購物袋 <span aria-hidden="true">＋</span></button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="about-row" id="about">
        <div class="about-copy">
            <p class="eyebrow">ROOTED IN NATURE</p>
            <h2>從一株植物，<br>開始一段日常。</h2>
            <p>森息從植物出發，分享以有機栽種原料製成的精油香氣。從植物來源、適切萃取到每一瓶裝填，我們珍惜原料本身的氣息，也相信香氣可以成為日常裡簡單而安定的儀式。</p>
            <a class="text-link" href="about.php">認識森息 →</a>
        </div>
        <div class="about-image-wrap">
            <img class="about-image" src="images/organic_lavender_aligned.jpg" alt="薰衣草精油與植物香氣" loading="lazy">
        </div>
    </div>
    <section class="about-values">
        <article><span>01</span>
            <h3>植物來源</h3>
            <p>以有機栽種植物為原料，珍惜每一種植物獨有的氣味輪廓。</p>
        </article>
        <article><span>02</span>
            <h3>純粹香氣</h3>
            <p>依植物特性採用合適的萃取方式，呈現自然香氣，不添加人工香精。</p>
        </article>
        <article><span>03</span>
            <h3>安心使用</h3>
            <p>每款精油皆標示品名與容量，使用前請詳閱商品標示及相關注意事項。</p>
        </article>
    </section>

    <section class="quote-band">
        <p>「一縷植物香氣，<br>讓日常多一點自然的留白。」</p>
        <span>— 森息・植物香氣</span>
    </section>
    <section class="home-contact" aria-label="聯絡我們">
        <div class="contact-heading">
            <p class="eyebrow">CONTACT US</p>
            <h2>關於香氣，<br>我們想多聽你說。</h2>
            <p>關於植物香氣、訂單或合作的想法，歡迎與我們聯絡。</p>
        </div>
        <a class="button button-dark" href="contact.php">聯絡我們 <span aria-hidden="true">→</span></a>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
