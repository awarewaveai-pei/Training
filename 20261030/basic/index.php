<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP網頁課程第一天</title>
</head>
<body>
<h1>第一節-PHP的基礎</h1>    
<h3>變數</h3>
<?php 

$money=100;
$name="劉勤永";

$money=200;
echo $money;
echo "<br>";
echo $name;
echo "<br>";
echo $name . "先生" . $money;
$money=500;
echo $money;

echo "<br>";
define("UNIT","勞動部勞動力發展署北基宜花金馬分署泰山訓練場");
echo UNIT;


$a=10;
$b=50;

$tmp=$a;
$a=$b;
$b=$tmp;
echo "<br>";
echo $a ;
echo $b;

?>



</body>
</html>