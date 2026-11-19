<?php
setcookie('user', 'pei', time() + 180);

header('Location: cookie.php');
exit();
