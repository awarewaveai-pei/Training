<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>成績表</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px auto;
            max-width: 1200px;
        }

        table {
            border-collapse: collapse;
            border: 1px solid #888;

        }

        th,
        td {
            border: 1px solid #888;
            padding: 8px 16px;
            text-align: center;
        }

        div {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            background: radial-gradient(circle, #f0f0f0, #ff9900, #ff5900);
            margin: 4px;
        }
    </style>
</head>

<body>
    <?php

    $scores = [
        'judy'  => ['國文' => 95, '英文' => 64, '數學' => 70, '地理' => 90, '歷史' => 84],
        'amo'   => ['國文' => 88, '英文' => 78, '數學' => 54, '地理' => 81, '歷史' => 71],
        'john'  => ['國文' => 45, '英文' => 60, '數學' => 68, '地理' => 70, '歷史' => 62],
        'peter' => ['國文' => 59, '英文' => 32, '數學' => 77, '地理' => 54, '歷史' => 42],
        'hebe'  => ['國文' => 71, '英文' => 62, '數學' => 80, '地理' => 62, '歷史' => 64]
    ];
    $first = reset($scores);
    ?>

    <?php
    foreach ($scores as $stu => $grade) {
        echo $stu . '：';

        foreach ($grade as $score) {
            echo $score . ' ';
        };
        echo '<br>';
    }
    ?>
    <hr>


    <table>
        <thead>
            <tr>
                <th></th>
                <?php foreach (array_keys($first) as $sub) { ?>
                    <th><?= $sub ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($scores as $stu => $grade) { ?>
                <tr>
                    <th><?= $stu ?></th>
                    <?php foreach ($grade as $score) { ?>
                        <td><?= $score ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>

            <hr>



        </tbody>
    </table>
    <hr>



    <hr>

    <h2>威力彩號產生器</h2>
    <?php
    $balls = [];
    $count = 0;
    while ($count < 6) {
        $num = rand(1, 38);
        if (!in_array($num, $balls)) {
            $balls[] = $num;
            $count++;
        }
    }

    echo "<pre>";
    print_r($balls);
    echo "</pre>";
    echo "<br>";

    foreach ($balls as $num) {
        echo '<div>' . $num . '</div>';
    }
    echo "<hr>";

    sort($balls);
    foreach ($balls as $num) {
        echo '<div>' . $num . '</div>';
    }
    echo "<br>";

    echo "一共選了 $count 次";
    echo "<hr>";
    ?>

    <h2>五百年內的閏年Leap Year</h2>
    <?php
    $leap_years = [];
    $thisyear = date("Y");
    echo "今年是西元年:" . $thisyear;
    echo "<br>";
    echo "500年內(" . ($thisyear + 500) . ")的閏年有:";
    echo "<br>";

    for ($i = $thisyear; $i <= $thisyear + 500; $i++) {
        if (($i % 4 == 0 && $i % 100 != 0) || $i % 400 == 0) {
            $leap_years[] = $i;
        }
        echo $i . "、 ";
    }
    ?>

    <table class="leap_year">

        <?php
        foreach ($leap_years as $idx => $value) {
            if ($idx % 10 == 0) {
                echo "<tr>";
            }
            echo "<td>{$value}</td>";
            if (($idx + 1) % 10 == 0 || $idx == count($leap_years) - 1) {
                echo "</tr>";
            }
        } ?>


    </table>
    <h2>天干地支</h2>

    <form method="get">

        請輸入西元年份：
        <input type="number" name="year" min="4" required>

        <button type="submit">查詢</button>

    </form>

    <?php

    $sky = ['甲', '乙', '丙', '丁', '戊', '己', '庚', '辛', '壬', '癸'];

    $land = ['子', '丑', '寅', '卯', '辰', '巳', '午', '未', '申', '酉', '戌', '亥'];

    if (isset($_GET['year'])) {
        $year = $_GET['year'];
        $gan = ($year - 4) % 10;
        $zhi = ($year - 4) % 12;

        echo "西元 $year 年是{$sky[$gan]}{$land[$zhi]}年";
    }
    ?>

    <br>
    <hr>
    <h2>陣列反轉</h2>
    <p>2, 4, 6, 1, 8, 9</p>
    <?php

    $a = [2, 4, 6, 1, 8, 9];

    $left = 0;
    $right = count($a) - 1;

    while ($left < $right) {

        $t = $a[$left];
        $a[$left] = $a[$right];
        $a[$right] = $t;

        $left++;
        $right--;
    }



    foreach ($a as $number) {
        echo $number . ", ";
    }
    echo "<br>";
    print_r($a);
    ?>

    <hr>
    <h2>字串取代</h2>
    <?php
    $password = "14584655645645456564564546513";
    $len = strlen($password);
    $result = str_repeat("*", $len);

    echo strlen($password);
    echo "<br>";
    echo $result

    ?>

    <hr>
    <h2>字串分割</h2>

    <pre>
    <?php
    $a = "this,is,a,book";
    $b = explode(',', $a);

    print_r($b);

    ?>
    </pre>
    <hr>
    <h2>字串組合</h2>

    <?php
    $a = "this,is,a,book";
    $b = explode(',', $a);
    $join = join(' ', $b);
    print_r($join);

    ?>
    <hr>
    <h2>子字串取用</h2>

    <?php
    $str = 'The sun shines over the beautiful mountains, and the blue sky is filled with soft white clouds.';
    echo substr($str, 0, 20);
    echo "<br>";

    $str2 = '太陽緩緩從山巒間升起，天空染上美麗的橘色與粉紅色。微風吹過翠綠的樹木，遠處傳來鳥兒悅耳的歌聲';
    echo mb_substr($str2, 0, 20);
    echo "<br>";

    $str3 = 'The sun shines over，天空染上美麗的橘色與粉紅色。微風吹過翠綠的樹木，遠處傳來鳥兒悅耳的歌聲';
    echo mb_substr($str3, 0, 30);
    echo "<br>";

    $str4 = '太陽緩緩從山巒間升起，天空染上美麗的橘色與粉紅色。微風吹過翠綠的樹木，遠處傳來鳥兒悅耳的歌聲';
    echo mb_substr($str4, -10);
    echo "<br>";
    ?>
    <hr>
    <h2>尋找字串與HTML、CSS運用</h2>

    <?php
    $str5 = '太陽緩緩從山巒間升起，天空染上美麗的橘色與粉紅色。微風吹過翠綠的樹木，遠處傳來鳥兒悅耳的歌聲';
    $a = "<span style= 'color: red; font-size: 50px;'>";
    $b = '還有';
    $c = '</span>';

    echo mb_substr($str5, 0, 10) . $a . $b . $c . mb_substr($str5, 11, 10);

    ?>
</body>

</html>