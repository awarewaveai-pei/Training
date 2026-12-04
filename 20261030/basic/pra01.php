<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>閏年</title>
</head>
<body>
<?php
$year=2400;
echo "西元年:".$year;
echo "<br>";
$result="";

if((($year % 4 == 0) &&  ($year % 100 !=0)) || ($year % 400==0) ){
    $result="閏年";
}else{
    $result="平年";
}

echo $result;
?>
</body>
</html>