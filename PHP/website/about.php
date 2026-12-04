<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = '關於森息';
$activePage = 'about';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="about-page">
    <section class="about-hero">
        <p class="eyebrow">ROOTED IN NATURE</p>
        <h1>讓植物的香氣，<br>回到日常。</h1>
        <p>森息從植物出發，分享以有機栽種原料製成的精油香氣。從植物來源、適切萃取到每一瓶裝填，我們珍惜原料本身的氣息，也相信香氣可以成為日常裡簡單而安定的儀式。</p>
    </section>
    <section class="about-values">
        <article><span>01</span><h3>植物來源</h3><p>以有機栽種植物為原料，珍惜每一種植物獨有的氣味輪廓。</p></article>
        <article><span>02</span><h3>純粹香氣</h3><p>依植物特性採用合適的萃取方式，呈現自然香氣，不添加人工香精。</p></article>
        <article><span>03</span><h3>安心使用</h3><p>每款精油皆標示品名與容量，使用前請詳閱商品標示及相關注意事項。</p></article>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>