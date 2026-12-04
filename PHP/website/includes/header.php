<?php
// 整站主題只改 $siteTheme：nature、lavender、sand、rose、ocean。
// 配色、字型與尺寸全部由 style.css 對應的主題區塊管理。
$siteTheme = 'ocean';
?>
<!DOCTYPE html>
<html lang="zh-Hant" data-theme="<?= h($siteTheme) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" id="theme-color">
    <title><?= h($pageTitle) ?>｜森息有機精油</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // 瀏覽器工具列顏色直接讀取 CSS 主題背景色，不另外設定色碼。
        document.getElementById('theme-color').content =
            getComputedStyle(document.documentElement).getPropertyValue('--paper').trim();
    </script>
</head>

<body>