<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>選擇結構</title>
</head>

<body>
    <h1>選擇結構</h1>
    <h2>if 語句</h2>
    <p>if 語句用於根據條件的真假來執行不同的程式碼。</p>

    <?php
    $a = 80;
    if ($a > 100) {  //注意條件式必能返回true 或 false的結果，
        echo "true", "，";
        echo "執行";
        //條件式為true時執行的程式碼

    } else {

        //條件式為false時執行的程式碼
        //要注意else並不是必須的，如果沒有加上else區段
        //那就表示當條件式為false時，不執行任何程式碼
        echo "false", "，";
        echo "不執行";
    }
    echo "<br>";

    $score = 80;
    $level = "";
    /*
    if ($score >= 90 && $score <= 100) {
        $level = "A";
    }else if ($score >= 80 && $score <= 89) {
        $level = "B";
    } else if ($score >= 70 && $score <= 79) {
        $level = "C";
    } else if ($score >= 60 && $score <= 69) {
        $level = "D";
    } else if ($score < 60) {
        $level = "E";
    } else {
        echo "分數輸入錯誤";
    }
        */


    if ($score > 100 || $score < 0) {
        echo "分數輸入錯誤";
    } else if ($score >= 90) {
        $level = "A";
    } else if ($score >= 80) {
        $level = "B";
    } else if ($score >= 70) {
        $level = "C";
    } else if ($score >= 60) {
        $level = "D";
    } else {
        $level = "E";
    }

    if ($level != "") {
        echo "成績為" . $score . "，";
        echo "<br>";
        echo "等級為" . $level . "，";
        echo "<br>";
    }

    switch ($level) {
        case "A":
            echo "表現優良，請繼續保持！";
            break;
        case "B":
            echo "值得肯定，還有進步空間";
            break;
        case "C":
            echo "需要更多的練習";
            break;
        case "D":
            echo "需要加強基本功！";
            break;
        case "E":
            echo "是否無心學業?";
    }



    ?>
</body>

</html>