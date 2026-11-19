<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>循環/重覆結構</title>
    <style>
        table{
            border-collapse: collapse;
        }
        td{
            border:1px solid #999;
            padding: 5px 10px;
            text-align: center;
        }
    </style>
</head>
<body>
<h2>for</h2>
 <?php 
 echo "<table>";
 echo     "<tr>";
 echo        "<td>次數</td>";
 echo        '<td>$i</td>';
 echo        '<td>$i<10</td>';
 echo        '<td>$i*10</td>';
 echo        '<td>$i=$i+1</td>';
 echo   " </tr>";
 for($i=0;$i<10;$i=$i+1){
    echo "<tr>";
        echo "<td>";
            echo "第".($i+1)."圈";
        echo "</td>";
        echo "<td>";
            echo $i;
        echo "</td>";
        echo "<td>";
            if($i<10){
                echo "T";
            }else{
                echo "F";
            }
        echo "</td>";
        echo "<td>";
            echo $i*10;
        echo "</td>";
        echo "<td>";
            if($i<10){
                echo $i+1;
            }
        echo "</td>";
    echo "</tr>";
}
echo "</table>";
echo "<br>";
 
 echo '$i的終值=>'.$i;

 ?>
<!-- table>tr*11>td*5 -->
<H2>while</H2>
<?php 

$score=40;
$count=0;
echo "原始成績:".$score;
echo "<br>";
while($score<70){
    $score=$score+10;
    $count=$count+1;
}
echo "加權次數:".$count;
echo "<br>";
echo "加權後成績:".($score-$count);
echo "<br>";
?>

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