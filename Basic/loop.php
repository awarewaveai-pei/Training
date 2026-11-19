<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>循環/重複結構</title>
    <style>
        table {
            text-align: center;
            border-collapse: collapse;
            border: 5px solid gray;
        }


        .table1 th,
        td {
            padding: 5px;
            border: 1px solid #b3e4be;
        }

        .table2 th,
        td {
            padding: 5px;
            border: 1px solid #e4b3b3;
        }

        .table1 th {
            background-color: #b3e4be;
        }



        .table2 th {
            background-color: #e4b3b3;
        }
    </style>
</head>


<body>
    <table class="table1">
        <thead>
            <tr>
                <th>圈數</th>
                <th>i</th>
                <th>i &lt; 10</th>
                <th>i × 10</th>
                <th>i + 1</th>
            </tr>
        </thead>
        <tbody>
            <?php
            for ($i = 0; $i < 10; $i = $i + 1) {
                echo "<tr>";
                echo "<td>第" . ($i + 1) . "圈</td>";
                echo "<td>" . $i . "</td>";
                echo "<td>";
                if ($i < 10) {
                    echo "T";
                } else {
                    echo "F";
                }
                echo "</td>";
                echo "<td>" . ($i * 10) . "</td>";
                echo "<td>";
                if ($i < 10) {
                    echo $i + 1;
                }
                echo "</td>";
                echo "</tr>";
            }

            ?>

        </tbody>
    </table>
    <br>
    <table class="table2">
        <thead>
            <tr>
                <th>圈數</th>
                <th>i</th>
                <th>i &lt; 10</th>
                <th>i × 10</th>
                <th>i + 1</th>
            </tr>
        </thead>
        <tbody>
            <?php
            for ($i = 0; $i < 10; $i = $i + 1) {
                echo "<tr>";
                echo "<td>第" . ($i + 1) . "圈</td>";
                echo "<td>" . $i . "</td>";
                echo "<td>";
                if ($i < 10) {
                    echo "T";
                } else {
                    echo "F";
                }
                echo "</td>";
                echo "<td>" . ($i * 10) . "</td>";
                echo "<td>" . ($i + 1) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <h2>while 迴圈</h2>
    <?php
    $score = 40;
    $count = 0;
    echo "原始成績為：" . "$score" . "<br>";
    while ($score < 70) {
        $score = $score + 10;
        $count = $count + 1;
    }
    echo "加權次數 " . $count . " 次" . "<br>";
    echo "加權後成績為：" . "$score" . "<br>";
    ?>
</body>

</html>