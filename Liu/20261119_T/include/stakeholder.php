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

    <!-- body：關係人專區 -->
    <main class="main">
        <div class="container">
            <section class="section">
                <h2>利害關係人溝通</h2>
                <p>優品辦公用品重視每一位利害關係人的意見。我們鑑別出股東、客戶、員工、供應商與社區五大利害關係人，並建立暢通的溝通管道，持續回應各方關注的議題。</p>
                <table>
                    <tr><th>利害關係人</th><th>關注議題</th><th>溝通管道</th><th>溝通頻率</th></tr>
                    <tr><td>股東／投資人</td><td>營運績效、公司治理</td><td>股東會、年報、投資人信箱</td><td>每年／不定期</td></tr>
                    <tr><td>客戶</td><td>產品品質、交貨時效</td><td>客服專線、滿意度調查</td><td>隨時／每半年</td></tr>
                    <tr><td>員工</td><td>薪資福利、職涯發展</td><td>勞資會議、內部意見箱</td><td>每季／隨時</td></tr>
                    <tr><td>供應商</td><td>採購規範、付款條件</td><td>供應商大會、評鑑訪視</td><td>每年</td></tr>
                    <tr><td>社區</td><td>環境保護、公益參與</td><td>公益活動、官網專區</td><td>不定期</td></tr>
                </table>
            </section>

            <section class="section">
                <h2>投資人資訊</h2>
                <div class="cards">
                    <div class="card">
                        <div class="icon">📊</div>
                        <h3>財務報告</h3>
                        <p>提供歷年年度財務報告與季報下載。</p>
                    </div>
                    <div class="card">
                        <div class="icon">🏛️</div>
                        <h3>股東會資訊</h3>
                        <p>2027 年股東常會預定於 6 月 15 日召開。</p>
                    </div>
                    <div class="card">
                        <div class="icon">⚖️</div>
                        <h3>公司治理</h3>
                        <p>董事會組成、公司章程與內部控制制度。</p>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>近三年營運概況</h2>
                <table>
                    <tr><th>年度</th><th>營業收入（新台幣千元）</th><th>稅後淨利（新台幣千元）</th><th>每股盈餘（元）</th></tr>
                    <tr><td>2023</td><td>485,200</td><td>36,800</td><td>3.68</td></tr>
                    <tr><td>2024</td><td>526,700</td><td>41,500</td><td>4.15</td></tr>
                    <tr><td>2025</td><td>571,300</td><td>47,900</td><td>4.79</td></tr>
                </table>
            </section>

            <section class="section">
                <h2>供應商專區</h2>
                <p>我們期望與供應商建立長期穩定的合作關係，共同落實誠信經營、環境保護與勞工人權。有意成為合作夥伴的廠商，歡迎透過 <a href="contact.php" style="color:#2e75b6;">聯絡表單</a> 與採購部聯繫。</p>
                <p>聯絡窗口：採購部 李經理 ｜ purchase@example.com</p>
            </section>
        </div>
    </main>

    <?php include_once "./inc/footer.php";?>
</body>
</html>
