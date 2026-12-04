<?php
$year = 2026;
$month = 11;
$firstDay = (int) date('w', mktime(0, 0, 0, $month, 1, $year));
$daysInMonth = (int) date('t', mktime(0, 0, 0, $month, 1, $year));
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $year; ?> 年 <?php echo $month; ?> 月月曆</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 350px;
            text-align: center;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 10px;
        }

        th {
            background-color: #eee;
        }

        .sunday {
            color: #c00;
        }

        .calendar tr> :first-child,
        .calendar tr> :last-child {
            background-color: #fce4ec;
        }
    </style>
</head>

<body>







    <?php
    $year = 2026;
    $month = 12;

    $totalDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);

    $firstDay = date('w', mktime(0, 0, 0, $month, 1, $year));

    // 'w' 會讓 PHP 回傳一個數字：
    // 'w' 回傳的數字	代表
    // 0	星期日
    // 1	星期一
    // 2	星期二
    // 3	星期三
    // 4	星期四
    // 5	星期五
    // 6	星期六

    // 為什麼是 w？
    // 因為 w 是英文 weekday（星期幾） 的縮寫。

    // 這是 PHP 已經規定好的寫法，不是我們自己取的名字。

    // 所以：
    // $firstDay = date('w', mktime(0, 0, 0, $month, 1, $year));


    // 整句就是：

    // 「取得指定年月的 1 號是星期幾，並把結果存進 $firstDay。」

    // 例如 1 號是星期三，$firstDay 就會得到 3。
    //     date() 是 PHP 內建的函式，寫法是 PHP 規定好的。

    // 它的基本格式是：
    // date(格式, 時間戳記)


    // 例如你的程式：
    // $firstDay = date('w', mktime(0, 0, 0, $month, 1, $year));


    // 拆開看：
    // 程式	意思
    // date()	PHP 內建的日期函式
    // 'w'	指定要取得「星期幾」
    // mktime(...)	產生指定日期的時間戳記
    // $firstDay =	把結果存進變數

    // date() 裡面一定要寫 'w' 嗎？
    // 不用！ date() 是固定的函式名稱，但裡面的格式可以改。

    // 例如：
    // date('Y'); // 年份
    // date('m'); // 月份
    // date('d'); // 幾號
    // date('w'); // 星期幾（0～6）
    // date('t'); // 當月有幾天


    // 所以你的行事曆使用 'w'，是因為我們要知道當月 1 號是星期幾。

    // 簡單記住：date() 是 PHP 已經寫好的功能，'w' 是你指定要取得的資料。


    ?>




    <?php
    $year = 2026;
    $month = 12;

    $totalDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $firstDay = date('w', mktime(0, 0, 0, $month, 1, $year));
    ?>

    <h2><?php echo "$year 年 $month 月"; ?></h2>

    <table class="calendar" border="1" cellpadding="10">
        <tr>
            <td>日</td>
            <td>一</td>
            <td>二</td>
            <td>三</td>
            <td>四</td>
            <td>五</td>
            <td>六</td>
        </tr>

        <?php
        echo "<tr>";

        // 1號前面補空白
        for ($i = 0; $i < $firstDay; $i++) {
            echo "<td></td>";
        }

        // 顯示日期
        for ($day = 1; $day <= $totalDays; $day++) {

            echo "<td>$day</td>";

            if (($firstDay + $day) % 7 == 0 && $day < $totalDays) {
                echo "</tr><tr>";
            }
        }

        // 最後一排補空白
        for ($i = $firstDay + $totalDays; $i % 7 != 0; $i++) {
            echo "<td></td>";
        }

        echo "</tr>";
        ?>
    </table>





</body>

</html>