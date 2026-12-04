<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>優品辦公用品有限公司</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

    <?php include_once "./inc/header.php" ?>

    <?php include_once "./inc/navbar.php" ?>

    <!-- body：首頁內容 -->
    <main class="main">
        <div class="container">
            <div class="banner">
                <h1>讓工作更有效率，從好用的辦公用品開始</h1>
                <p>文具、紙品、事務機耗材、辦公家具，一站購足，企業採購享專屬優惠</p>
                <a href="products.php" class="btn">立即選購</a>
            </div>

            <section class="section">
                <h2>為什麼選擇我們</h2>
                <div class="cards">
                    <div class="card">
                        <div class="icon">🚚</div>
                        <h3>快速到貨</h3>
                        <p>雙北地區當日下單、隔日送達，全台 48 小時內到貨。</p>
                    </div>
                    <div class="card">
                        <div class="icon">💰</div>
                        <h3>企業優惠</h3>
                        <p>企業會員享批量折扣與月結服務，採購更省心。</p>
                    </div>
                    <div class="card">
                        <div class="icon">✅</div>
                        <h3>品質保證</h3>
                        <p>嚴選國內外知名品牌，所有商品享七天鑑賞期。</p>
                    </div>
                    <div class="card">
                        <div class="icon">🎧</div>
                        <h3>專人服務</h3>
                        <p>專屬業務顧問協助規劃辦公室採購需求。</p>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>最新消息</h2>
                <table>
                    <tr>
                        <th>日期</th>
                        <th>內容</th>
                    </tr>
                    <tr>
                        <td>2026-11-15</td>
                        <td>年終盤點特賣會開跑，指定文具全面 85 折</td>
                    </tr>
                    <tr>
                        <td>2026-11-01</td>
                        <td>新進環保再生影印紙系列上架</td>
                    </tr>
                    <tr>
                        <td>2026-10-20</td>
                        <td>企業會員線上採購系統全新改版</td>
                    </tr>
                </table>
            </section>
        </div>
    </main>

    <?php include_once "./inc/footer.php"; ?>
</body>

</html>