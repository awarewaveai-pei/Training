<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $_SESSION['login'] = 12;
    $_SESSION['a'] = 100;
    echo $_SESSION['login'];
    echo '<br>';
    echo $_SESSION['a'];




    ?>

</body>

</html>