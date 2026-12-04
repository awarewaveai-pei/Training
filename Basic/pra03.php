<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>尋找字元(while)</title>
</head>

<body>

    <h2>
        尋找字元(使用while)</h2>
    <ul>
        <li>給定一個字串句子</li>
        <li>給定一個單字或字母</li>
        <li>尋找相符的內容</li>
        <li>印出尋找到的單字或字母所在句子中的位置</li>
    </ul>
    <?php
    $str = "印出尋找到的單字或字母所在句子中的位置";
    echo "字串:" . $str;
    echo "<br>";
    $target = "單字";
    echo "尋找的字串或字元" . $target;
    echo "<br>";

    $notfind = true;
    $position = 0;
    while ($notfind) {
        echo "<br>";
        echo "position：" . $position;
        echo "<br>";
        echo '<span style="color: red;">沒找到</span>' . $notfind;
        echo "<br>";
        $search = mb_substr($str, $position, mb_strlen($target));
        echo "取出的字串：" . $search;
        echo "<br>";
        if ($search == $target) {
            $notfind = false;
            echo "notfind" . $notfind;
            echo "<br>";
            echo "找到的目標字元在源字串的第" . $position . "個位置上";
            echo "<br>";
        }
        $position = $position + 1;
    }

    ?>


</body>

</html>