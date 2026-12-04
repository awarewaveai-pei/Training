<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php 網頁課程第一天</title>
    <style>
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 300px));
            justify-content: center;
            gap: 16px;
        }

        .gallery img {
            display: block;
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <h1>第一節-PHP的基礎</h1>
    <h2>變數</h2>
    <p>PHP是一種開源的伺服器端腳本語言，主要用於Web開發。 </p>
    <?php

    $money = 100;
    $name = "黃珮菁";
    echo $money;
    echo "<br>";
    echo $name;
    echo "<br>";
    echo $name . "小姐，擁有" . $money . "元";

    echo "<br>";
    $money = 200;
    echo $money;
    echo "<br>";
    define("PI", 3.14);
    echo PI;
    echo "<br>";
    define("Unit", "Soulful Expression Organization");
    echo Unit;
    echo "<br>";
    echo Unit;
    echo "<br>";

    $images = [
        "images/photo1.jpg",
        "images/photo2.jpg",
    ];

    ?>
    <div class="gallery">
        <?php
        foreach ($images as $image) {
            echo '<img src="' . htmlspecialchars($image, ENT_QUOTES, "UTF-8") . '" alt="圖片">';
        }
        ?>
    </div>
    <?php
    echo "<br>";
    if (1 < 2 && 2 < 3) {
        echo "1小於2，2小於3";
    }

    if (false) {
        echo "，這裡不會執行";
    } else {
        echo "，這裡會執行";
    }

    echo "<br>";

    $a = 10;
    $b = 50;

    $temp = $a;
    $a = $b;
    $b = $temp;
    unset($temp);

    echo $a;
    echo "<br>";
    echo $b;
    echo "<br>";
    echo "a = " . $a;
    echo "<br>";
    echo "b = " . $b;

    ?>
</body>

</html>