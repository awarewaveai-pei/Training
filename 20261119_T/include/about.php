<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>優品辦公用品有限公司</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <!-- navbar -->
    <?php //$file=basename(__FILE__, '.php'); ?> 
    <?php include_once "./inc/header.php" ?>

    <?php include_once "./inc/navbar.php" ?>

    <!-- body：關於我們 -->
    <main class="main">
        <div class="container">
            <section class="section">
                <h2>公司簡介</h2>
                <p>優品辦公用品有限公司成立於 2005 年，總部位於台北市，專營各式辦公文具、紙品、事務機耗材與辦公家具。二十年來秉持「品質、效率、服務」的經營理念，服務超過 3,000 家企業、學校與政府機關。</p>
                <p>我們相信，好的辦公用品能讓工作更順手、讓團隊更有效率。因此我們嚴選每一項商品，並提供完善的售後服務，成為客戶最信賴的辦公夥伴。</p>
            </section>

            <section class="section">
                <h2>經營理念</h2>
                <div class="cards">
                    <div class="card">
                        <h3>品質第一</h3>
                        <p>所有商品經過嚴格檢驗，只提供值得信賴的品牌與產品。</p>
                    </div>
                    <div class="card">
                        <h3>效率至上</h3>
                        <p>完善的倉儲物流系統，確保訂單快速、正確送達。</p>
                    </div>
                    <div class="card">
                        <h3>永續環保</h3>
                        <p>積極推廣再生紙品與環保文具，與客戶一同愛護地球。</p>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>公司沿革</h2>
                <table>
                    <tr><th>年份</th><th>里程碑</th></tr>
                    <tr><td>2005</td><td>公司成立，於台北開設第一間門市</td></tr>
                    <tr><td>2010</td><td>成立企業採購部門，推出月結服務</td></tr>
                    <tr><td>2016</td><td>啟用桃園物流中心，全台 48 小時到貨</td></tr>
                    <tr><td>2022</td><td>上線企業線上採購平台</td></tr>
                    <tr><td>2026</td><td>服務企業客戶突破 3,000 家</td></tr>
                </table>
            </section>
        </div>
    </main>

    <?php include_once "./inc/footer.php";?>
</body>
</html>
