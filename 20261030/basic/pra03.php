<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>尋找字元(While)</title>
</head>

<body>

    <h2>尋找字元(使用while)</h2>

    <ul>
        <li>給定一個字串句子</li>
        <li>給定一個單字或字母</li>
        <li>尋找相符的內容</li>
        <li>印出尋找到的單字或字母所在句子中的位置</li>
    </ul>
    <?php
    $str = "印出尋找到的單字或字母所在句子中的位置";
    echo "字串:" . $str;
    echo "<BR>";
    $target = "單字";

    echo "尋找的字串或字元:" . $target;

    $notfind = true; //是否有找到的旗標
    $position = 0;   //要從$str的那個位置開始找

    echo "<br>";
    while ($notfind) {
        echo "position:" . $position;
        echo "<br>";
        echo "notfind:" . $notfind;
        echo "<br>";
        $search = mb_substr($str, $position, mb_strlen($target));
        echo "取出的字串:" . $search;
        echo "<br>";
        if ($search == $target) {
            $notfind = false;
            echo "notfind:" . $notfind;
            echo "<br>";
            echo "找到的目標字元在原字串的" . $position . "位置上";
            echo "<br>";
        }
        $position = $position + 1;  //$position++

    }

    //echo "last position:".$position;
    echo mb_strpos($str, $target);


    ?>
    <hr>
    <h2>使用for 迴圈</h2>
    <?php

    $str = "印出尋找到的單字或字母所在句子中的位置";
    echo "字串:" . $str;
    echo "<BR>";
    $target = "單字";

    echo "尋找的字串或字元:" . $target;

    //$notfind=true; //是否有找到的旗標
    //$position=0;   //要從$str的那個位置開始找

    echo "<br>";

    for ($i = 0; $i < (mb_strlen($str) - mb_strlen($target) + 1); $i++) {
        echo "position:" . $i;
        echo "<br>";
        /* echo "notfind:".$notfind;
    echo "<br>"; */
        $search = mb_substr($str, $i, mb_strlen($target));
        echo "取出的字串:" . $search;
        echo "<br>";
        if ($search == $target) {
            //$notfind=false;
            //echo "notfind:".$notfind;
            echo "<br>";
            echo "找到的目標字元在原字串的" . $i . "位置上";
            echo "<br>";
            break;
        }
        //$position=$position+1;  //$position++
    }




    ?>

</body>

</html>