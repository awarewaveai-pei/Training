<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>閏年</title>
</head>

<body>
    <h1>
        <?php
        $year = 2304;
        $result = "";

        echo "西元" . $year;
        if ((($year % 4 == 0) && ($year % 100 != 0)) || ($year % 400 == 0)) {
            $result = "是閏年";
        } else {
            $result = "是平年";
        }
        echo  $result;

        ?>
    </h1>
</body>

</html>