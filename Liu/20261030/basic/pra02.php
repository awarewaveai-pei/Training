<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>迴圈練習</title>
    <style>
        .nine{
            border-collapse: collapse;
            border:3px double #666;
            box-shadow: 3px 3px 10px #999;
            padding:10px;
        }
        .nine td{
            border:1px solid #ccc;
            padding:3px 6px;
            text-align: center;
        }
        .ninenine{
            border-collapse: collapse;
            border:3px double #666;
            box-shadow: 3px 3px 10px #999;
            padding:10px;
            margin-top:30px;
        }
        .ninenine td{
            border:1px solid #ccc;
            padding:3px 6px;
            text-align: center;
        }
        .ninenine tr:nth-child(1){
            background:lightgreen;
        }
        .ninenine td:nth-child(1){
            background:lightgreen;
        }
    </style>
</head>
<body>
   <h2>使用for迴圈來產生以下的數列</h2>

<ul>
    <li>1,3,5,7,9……n</li>
    <li>10,20,30,40,50,60……n</li>
    <li>3,5,7,11,13,17……97</li>
</ul>
<?php
for($i=1;$i<30;$i=$i+2){
    echo $i;
    echo ", ";
}
echo "<hr>";
for($i=1;$i<30;$i++){
    if($i%2!=0){
        echo $i;
        echo ", ";
    }
}
echo "<hr>";
for($i=10;$i<100;$i=$i+10){
    echo $i;
    echo ", ";
}
echo "<hr>";
for($i=1;$i<10;$i=$i+1){
    echo $i * 10;
    echo ", ";
}
?>
<hr>
<div style="width:800px;border: 1px solid black;padding: 10px;word-wrap: break-word;">


<?php 

// 從 3 開始逐一檢查到 99（不含 100）
for($i=3;$i<100;$i++){
    // 先假設目前的數字 $i 是質數
    $isPrime=true;

    // 從 2 開始，逐一嘗試能否整除 $i（不含 $i 本身）
    for($j=2;$j<$i;$j++){
        // 如果 $i 能被 $j 整除，代表 $i 有除了 1 和自己以外的因數
        if( $i % $j == 0){
            // 所以 $i 不是質數，把標記改為 false
            $isPrime=false;
            // 已經確定不是質數，不需要再繼續檢查，直接跳出內層迴圈
            break;
        }

    }

    // 檢查經過內層迴圈後，$isPrime 是否仍為 true
    if($isPrime){
        // 若仍為 true，代表 $i 是質數，輸出該數字並接上逗號
        echo $i. ",";
    }
} 

?>
<hr>
<?php 

for($i=3;$i<100;$i++){
    //這裏設定一個旗標,用來表示測試的數字是否為質數
    $isPrime=true;

    //建立一個迴圈用來測試2~$i-1的所有因數是否可以整除
    for($j=2;$j*$j<=$i;$j++){
        if( $i % $j == 0){
            $isPrime=false;
            break;
        }
    }
    if($isPrime){
        echo $i. ",";
    }
}


?>
</div>
<h2>九九乘法表</h2>
<table class='nine'>
<?php 
for($i=1;$i<=9;$i++){
    echo "<tr>";
    for($j=1;$j<=9;$j++){
        //echo "<td>".$i." x ".$j." = ".( $i * $j)."</td>";
        echo "<td> $j x $i = ".( $i * $j)."</td>";
    }
    echo "</tr>";
}


?>
</table>
<table class='ninenine'>
    <tr>
        <td></td>
        <td>1</td>
        <td>2</td>
        <td>3</td>
        <td>4</td>
        <td>5</td>
        <td>6</td>
        <td>7</td>
        <td>8</td>
        <td>9</td>
    </tr>
<?php 
for($i=1;$i<=9;$i++){
    echo "<tr>";
    for($j=0;$j<=9;$j++){

        if($j==0){
            echo "<td> $i </td>";
        }else{
            //echo "<td>".$i." x ".$j." = ".( $i * $j)."</td>";
            echo "<td>".( $i * $j)."</td>";
        }
    }
    echo "</tr>";
}


?>
</table>
<table class='ninenine'>
    <tr>
        <td></td>
        <td>1</td>
        <td>2</td>
        <td>3</td>
        <td>4</td>
        <td>5</td>
        <td>6</td>
        <td>7</td>
        <td>8</td>
        <td>9</td>
    </tr>
<?php 
for($i=1;$i<=9;$i++){
    echo "<tr>";
    for($j=0;$j<=9;$j++){

        if($j==0){
            echo "<td> $i </td>";
        }else{
            //echo "<td>".$i." x ".$j." = ".( $i * $j)."</td>";
            echo "<td>";
            if($i>=$j){
                echo $i * $j;
            }else{
                echo "";
            }
            echo "</td>";
        }
    }
    echo "</tr>";
}


?>
</table>


<table>
    <tr>
        <td>1x1=1</td>
        <td>2x1=2</td>
        <td>3x1=3</td>
        <td>4x1=4</td>
        <td>5x1=5</td>
        <td>6x1=6</td>
        <td>7x1=7</td>
        <td>8x1=8</td>
        <td>9x1=9</td>
        <td>10x1=9</td>
        <td>11x1=9</td>
        <td>12x1=9</td>
        <td>13x1=9</td>
    </tr>
    <tr>
        <td>2x1=2</td>
        <td>2x2=3</td>
        <td>2x3=6</td>
        <td>2x4=8</td>
        <td>2x5=10</td>
        <td>2x6=12</td>
        <td>2x7=14</td>
        <td>2x8=16</td>
        <td>2x9=18</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</table>

<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>

</body>
</html>