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

    <!-- body：與我們聯絡 -->
    <main class="main">
        <div class="container">
            <section class="section">
                <h2>聯絡資訊</h2>
                <div class="cards">
                    <div class="card">
                        <div class="icon">📞</div>
                        <h3>客服專線</h3>
                        <p>(02) 2345-6789</p>
                        <p>週一至週五 09:00–18:00</p>
                    </div>
                    <div class="card">
                        <div class="icon">✉️</div>
                        <h3>電子郵件</h3>
                        <p>service@example.com</p>
                        <p>我們將於一個工作天內回覆</p>
                    </div>
                    <div class="card">
                        <div class="icon">📍</div>
                        <h3>門市地址</h3>
                        <p>台北市中正區辦公路 100 號</p>
                        <p>捷運辦公站 2 號出口步行 3 分鐘</p>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>線上留言</h2>
                <p>有任何商品詢問、企業採購或合作需求，歡迎填寫以下表單，我們將盡快與您聯繫。</p>
                <form action="#" method="post">
                    <table>
                        <tr>
                            <th>姓名</th>
                            <td><input type="text" name="name" required style="width:100%;padding:6px;"></td>
                        </tr>
                        <tr>
                            <th>公司名稱</th>
                            <td><input type="text" name="company" style="width:100%;padding:6px;"></td>
                        </tr>
                        <tr>
                            <th>電子郵件</th>
                            <td><input type="email" name="email" required style="width:100%;padding:6px;"></td>
                        </tr>
                        <tr>
                            <th>聯絡電話</th>
                            <td><input type="tel" name="phone" style="width:100%;padding:6px;"></td>
                        </tr>
                        <tr>
                            <th>詢問類別</th>
                            <td>
                                <select name="type" style="width:100%;padding:6px;">
                                    <option value="product">商品詢問</option>
                                    <option value="business">企業採購</option>
                                    <option value="service">售後服務</option>
                                    <option value="other">其他</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>留言內容</th>
                            <td><textarea name="message" rows="5" required style="width:100%;padding:6px;"></textarea></td>
                        </tr>
                    </table>
                    <button type="submit" class="btn" style="border:none;cursor:pointer;">送出留言</button>
                </form>
            </section>
        </div>
    </main>

    <?php include_once "./inc/footer.php";?>
</body>
</html>
