<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>迴圈畫幾何圖形</title>
    <style>
        * {
            font-family:'Courier New', Courier, monospace
        }
    </style>
</head>
<body>
<h2>使用迴圈製作以下的排列圖形</h2>
<img src="basic-lesson-02-003.png" alt="">
<p>&nbsp</p>
<h2>直角三角形</h2>
<?php
for($i=0;$i<5;$i++){
    for($j=0;$j<=$i;$j++){
        echo "*";
    }

    echo "<br>";
}
for($i=0;$i<5;$i++){
    echo "i=".$i;
    echo " -- ";
    echo "j<=".$i;
    for($j=0;$j<=$i;$j++){
        echo "*";
    }

    echo "<br>";
}

?>
<h2>倒直角三角形</h2>
<?php
for($i=0;$i<5;$i++){

    for($j=5;$j>$i;$j--){
        echo "*";
    }

    echo "<br>";
}
echo "<br>";
for($i=0;$i<5;$i++){
    echo "i=".$i;
    echo " -- ";
    echo "j<=".$i;
    for($j=5;$j>$i;$j--){
        echo "*";
    }

    echo "<br>";
}
?>
<h2>正三角形</h2>
<?php

for($i=0;$i<5;$i++){
    echo "i=".$i;
    echo " -> ";
    for($j=0;$j<4-$i;$j++){
        echo "&nbsp;";
    }

    for($k=0;$k<2*$i+1;$k++){
        echo "*";
    }
 
   echo "<br>";
}


?>
<hr>
ABCDEFGHIJK

<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
<p>&nbsp</p>
</body>
</html>