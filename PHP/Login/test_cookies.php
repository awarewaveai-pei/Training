<?php
setcookie('user', 'pei', time() + 180);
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
    echo $_COOKIE['user'] ?? 'Cookie 已設定，請重新整理頁面';
    ?>

    <div id="box"></div>

    <script>
        let box = document.getElementById("box");
        box.innerText = document.cookie;
    </script>
</body>

</html>
