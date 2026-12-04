<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>日期與時間</title>
</head>

<body>
    <?php
    echo date("Y/m/d");
    echo "<br>";
    echo date("m月j日 l");
    echo "<br>";
    echo date("Y-n-j");
    echo "<br>";
    echo date("Y-m-d");
    echo "<br>";
    echo "今天是西元" . date("Y年m月d日");
    $day_status = (date("N") < 6) ? "工作日" : "假日";
    echo "為" . $day_status;
    ?>

    <h2>利用迴圈來計算連續五個周一的日期 例：</h2>
    <ul>
        <?php
        $example_monday = strtotime("2021-10-04");
        for ($i = 0; $i < 5; $i++) {
            echo "<li>" . date("Y-m-d", $example_monday) . " 星期一</li>";
            $example_monday = strtotime("+7 days", $example_monday);
        }
        ?>
    </ul>
    <?php
    echo "<br>";
    $mon = "2026-11-2";
    $mon_time = strtotime($mon);

    for ($i = 0; $i < 5; $i++) {
        $mon_time = strtotime("+7 days", $mon_time);
        echo date("Y-m-d l", $mon_time);
        echo "<br>";
    }
    ?>
</body>

</html>