    <!-- navbar -->
     <?php $file = pathinfo($_SERVER['SCRIPT_NAME'], PATHINFO_FILENAME);?>

    <nav class="navbar">
        <div class="container">
            <ul>
                <li><a <?= ($file=='index')?"class='active'":""; ?> href="index.php">首頁</a></li>
                <li><a <?= ($file=='about')?"class='active'":""; ?> href="about.php">關於我們</a></li>
                <li><a <?= ($file=='products')?"class='active'":""; ?> href="products.php">產品介紹</a></li>
                <li><a <?= ($file=='contact')?"class='active'":""; ?> href="contact.php">與我們聯絡</a></li>
                <li><a <?= ($file=='stakeholder')?"class='active'":""; ?> href="stakeholder.php">關係人專區</a></li>
            </ul>
        </div>
    </nav>