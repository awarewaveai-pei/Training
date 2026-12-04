<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>選擇結構</title>
</head>
<body>
<h1>選擇結構</h1>
<?php
$a=80;

if($a>100){
    //true
    echo "true";
    echo "dsfasdfasdfadsf";
}else{
    //false
    echo "false";
    echo "13221312313122";
}
echo "<br>";

$score=80;

$level="";

if($score>100 || $score<0){
    echo "成績錯誤，請確認正確的成績數字，目前的成績為".$score;
}else if($score>=90){
    $level="A";
}else if($score>=80){
    $level="B";
}else if($score>=70){
    $level="C";
}else if($score>=60){
    $level="D";
}else{
    $level="E";
}

if($level!=""){
    echo "成績為".$score;
    echo "<br>";
    echo "等級為".$level;
    echo "<br>";

    switch($level){
        case "A":
            echo "表現優良，請繼續保持";
        break;
        case "B":
            echo "值得肯定，還有進步空間";
        break;
        case "C":
            echo "需要更多的練習";
        break;
        case "D":
            echo "需要加強基本功";
        break;
        default:
            echo "是否無心學業?";
    }

}


?>

</body>
</html>