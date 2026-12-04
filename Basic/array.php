<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>陣列</title>
</head>

<body>
    <?php
    $students = array();
    $students = [1, 2, 3];
    echo "<pre>";
    print_r($students);
    var_dump($students);
    echo "</pre>";
    echo "<hr>";
    $students = ["甲", "乙", "丙"];
    echo "<pre>";
    print_r($students);
    var_dump($students);
    echo "</pre>";
    echo "<hr>";
    $students[0] = 1;
    $students[1] = 2;
    $students[2] = 3;
    echo "<pre>";
    print_r($students);
    var_dump($students);
    echo "</pre>";
    echo "<hr>";
    $students['國文'] = 29;
    $students['英文'] = 88;
    $students['數學'] = 65;
    echo "<pre>";
    print_r($students);
    var_dump($students);
    echo "</pre>";

    echo "<hr>";
    if (is_array($students)) {
        echo "students是陣列";
    } else {
        echo "students才不是陣列";
    }
    echo "<hr>";
    $a = 29;
    if (in_array($a, $students)) {
        echo "{$a}有在陣列中";
    } else {
        echo "{$a}並沒有在陣列中";
    }
    echo "<hr>";
    sort($students);
    echo "<pre>";
    print_r($students);
    echo "</pre>";
    echo "<hr>";
    rsort($students);
    echo "<pre>";
    print_r($students);
    echo "</pre>";
    echo "<hr>";
    $seats = [];
    $seats = array_fill(0, 100, 0);
    echo "<pre>";
    print_r($seats);
    echo "</pre>";
    echo "<hr>";
    $array = [12, 33, 67, '甲' => 'mack', '乙' => 'jack', 'HI'];
    echo "<pre>";
    print_r($array);
    echo "</pre>";
    echo array_search('33', $array) . "、";
    echo array_search('mack', $array) . "、";
    echo array_search('HI', $array);
    echo "<hr>";

    echo "<br>";
    echo $array[1 * 3];
    echo "<br>";

    echo $array[2];
    echo "<br>";

    echo $array[array_search(67, $array)];
    echo "<br>";
    echo $array[array_search('judy', $array)];
    echo "<hr>";

    echo "<pre>";
    print_r(array_keys($array));
    echo "</pre>";
    echo "<hr>";
    $new_array = array_merge($array, $students);
    echo "<pre>";
    print_r($new_array);
    echo "</pre>";
    echo "<hr>";

    $test = ['甲' => 'Renona', '丙' => 'Luna'];
    echo "<pre>";
    print_r(array_keys($test));
    echo "</pre>";
    echo "<hr>";
    $test1_arry = array_merge($array, $test);
    echo "<pre>";
    print_r($test1_arry);
    echo "</pre>";

    echo "<hr>";

    $implode_str = implode(',', $test1_arry);
    echo $implode_str;

    echo "<hr>";

    echo "<pre>";
    print_r(explode(',', $implode_str));
    echo "</pre>";
    echo "<hr>";

    ?>
</body>

</html>