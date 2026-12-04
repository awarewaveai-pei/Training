<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>優品辦公用品有限公司</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
        <?php //$file=basename(__FILE__, '.php'); ?> 
    <?php include_once "./inc/header.php" ?>
    <?php include_once "./inc/navbar.php" ?>

    <!-- body：產品介紹 -->
    <main class="main">
        <div class="container">
            <section class="section">
                <h2>文具用品</h2>
                <div class="cards">
                    <div class="card">
                        <div class="icon">🖊️</div>
                        <h3>中性筆（12 入）</h3>
                        <p>0.5mm 滑順書寫，黑／藍／紅三色可選。</p>
                        <p class="price">NT$ 180</p>
                    </div>
                    <div class="card">
                        <div class="icon">📎</div>
                        <h3>迴紋針（100 入）</h3>
                        <p>不鏽鋼材質，不易生鏽變形。</p>
                        <p class="price">NT$ 45</p>
                    </div>
                    <div class="card">
                        <div class="icon">📌</div>
                        <h3>釘書機組</h3>
                        <p>含釘書機與 1,000 支釘書針，可裝訂 20 張。</p>
                        <p class="price">NT$ 150</p>
                    </div>
                    <div class="card">
                        <div class="icon">🖍️</div>
                        <h3>螢光筆（6 色）</h3>
                        <p>雙頭設計，粗細兩用，色彩鮮明。</p>
                        <p class="price">NT$ 120</p>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>紙品與檔案管理</h2>
                <div class="cards">
                    <div class="card">
                        <div class="icon">📄</div>
                        <h3>A4 影印紙（500 張）</h3>
                        <p>80 磅高白度，雷射／噴墨印表機皆適用。</p>
                        <p class="price">NT$ 135</p>
                    </div>
                    <div class="card">
                        <div class="icon">📁</div>
                        <h3>L 型資料夾（10 入）</h3>
                        <p>透明 PP 材質，防水耐用。</p>
                        <p class="price">NT$ 60</p>
                    </div>
                    <div class="card">
                        <div class="icon">🗂️</div>
                        <h3>二孔檔案夾</h3>
                        <p>A4 尺寸，7 公分寬背，可收納約 500 張。</p>
                        <p class="price">NT$ 95</p>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>事務機耗材與辦公家具</h2>
                <table>
                    <tr><th>品名</th><th>規格</th><th>售價</th></tr>
                    <tr><td>雷射印表機碳粉匣</td><td>黑色，約可印 3,000 張</td><td class="price">NT$ 1,890</td></tr>
                    <tr><td>噴墨墨水匣</td><td>彩色三色組</td><td class="price">NT$ 790</td></tr>
                    <tr><td>人體工學辦公椅</td><td>網背透氣、可調扶手與高度</td><td class="price">NT$ 4,990</td></tr>
                    <tr><td>多功能辦公桌</td><td>140 x 70 cm，附抽屜</td><td class="price">NT$ 3,600</td></tr>
                </table>
            </section>
        </div>
    </main>

    <?php include_once "./inc/footer.php";?>
</body>
</html>
