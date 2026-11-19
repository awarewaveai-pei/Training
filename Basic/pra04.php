<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>直角三角形</h2>
    <?php
    for ($i = 0; $i < 5; $i++) {
        for ($j = 0; $j <= $i; $j++) {
            echo "＊";
        }
        echo "<br>";
    }
    ?>
    <h2>倒直角三角形 方法一</h2>
    <?php
    for ($i = 0; $i < 5; $i++) {
        for ($j = 5; $j > $i; $j--) {
            echo "＊";
        }
        echo "<br>";
    }
    ?>

    <h2>倒直角三角形 方法二</h2>
    <?php
    for ($i = 0; $i < 5; $i++) {
        for ($j = 0; $j < 5 - $i; $j++) {
            echo "＊";
        }
        echo "<br>";
    }
    ?>


    <h2>正三角形</h2>

    <?php
    $layer = 5;

    for ($i = 0; $i < $layer; $i++) {
        for ($j = 0; $j < $layer - $i - 1; $j++) {
            echo "　";
        }
        for ($k = 0; $k < 2 * $i + 1; $k++) {
            echo "＊";
        }
        echo "<br>";
    }
    ?>


    <?php

    $layer = 5;

    for ($i = 0; $i < $layer; $i++) {
        for ($j = 0; $j < $layer - $i - 1; $j++) {
            echo "　";
        }
        for ($k = 0; $k < $i * 2 + 1; $k++) {
            echo "<span style='color:red;'>＊</span>";
        }
        echo "<br>";
    }

    ?>

    <?php
    $layer = 5;
    for ($i = 0; $i < $layer; $i++) {
        // 做空格
        for ($j = 0; $j < $layer - $i - 1; $j++) {
            echo "　";
        }
        // 做星星
        for ($k = 0; $k < $i * 2 + 1; $k++) {
            echo "＊";
        }
        echo "<br>";
    }




    ?>

</body>

</html>