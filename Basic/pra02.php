<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            letter-spacing: 2px;
        }

        table {
            border-collapse: collapse;
            border: 5px solid pink;
            margin-top: 50px;
        }

        .n8 {
            text-align: center;

        }

        th,
        td {
            border: 1px solid gray;
            padding: 5px 5px;

        }

        th {
            background: rgb(235, 147, 147);
            color: white;
        }
    </style>
</head>

<body>
    <h2>使用for迴圈來產生以下數列</h2>
    <?php
    for ($i = 1; $i < 30; $i = $i + 2)
        echo $i . "、";
    echo "<br>";
    echo "<hr>";


    for ($j = 1; $j < 10; $j = $j + 1)
        echo ($j * 10) . "、";
    echo "<br>";
    echo "<br>";


    ?>
    <hr>
    <div style="background-color: #b3e4be;">

        <?php

        // 從 3 開始，一個一個數，數到 100
        for ($K = 3; $K <= 100; $K = $K + 1) {

            // 先假設現在這個數字是質數
            $isPrime = true;

            // 拿 2、3、4……去除現在的數字
            for ($L = 2; $L < $K; $L = $L + 1) {

                // 如果除完剛剛好，沒有剩下
                if ($K % $L === 0) {

                    // 代表現在這個數字不是質數
                    $isPrime = false;

                    // 已經知道不是質數，不用再除下去
                    break;
                } // 結束 if

            } // 結束裡面的 for

            // 如果現在這個數字是質數
            if ($isPrime) {

                // 就把這個數字顯示出來
                echo $K . "、";
            } // 結束 if

        } // 結束外面的 for

        ?>
        <hr>

    </div>
    <div>
        <h2>九九乘法表</h2>

        <table class="n9">

            <?php

            for ($i = 1; $i <= 9; $i++) {

                echo "<tr>";
                for ($j = 1; $j <= 9; $j++) {
                    echo "<td> $j X $i = " . ($i * $j) . "</td>";
                }
                echo "</tr>";
            }


            ?>


        </table>
        <table class="n8">
            <thead>
                <tr>
                    <th>@ </th>
                    <?php
                    for ($j = 1; $j <= 9; $j++) {
                        echo "<th>" . $j . "</th>";
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                for ($i = 1; $i <= 9; $i++) {
                    echo "<tr><th>" . $i . "</th>";
                    for ($j = 1; $j <= 9; $j++) {
                        echo "<td>" . ($i * $j) . "</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <div>
        <h2>區間車票價格表（範例）</h2>
        <p>以下票價為練習用範例，並非實際票價。</p>
        <?php
        $stations = ["台北", "板橋", "桃園", "新竹", "台中"];
        $fares = [
            [0, 20, 50, 100, 200],
            [20, 0, 40, 90, 190],
            [50, 40, 0, 60, 160],
            [100, 90, 60, 0, 100],
            [200, 190, 160, 100, 0]
        ];
        ?>
        <table>
            <thead>
                <tr>
                    <th>起站＼終點</th>
                    <?php
                    foreach ($stations as $station) {
                        echo "<th>" . $station . "</th>";
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($stations as $row => $station) {
                    echo "<tr><th>" . $station . "</th>";
                    foreach ($stations as $column => $destination) {
                        if ($row === $column) {
                            echo "<td>—</td>";
                        } else {
                            echo "<td>" . $fares[$row][$column] . " 元</td>";
                        }
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>