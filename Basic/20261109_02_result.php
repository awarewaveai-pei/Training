<?php
// 先準備三個變數：錯誤訊息、BMI 數值和體位說明。
// null 表示 BMI 還沒有計算，空字串表示還沒有訊息。
$error = '';
$bmi = null;
$result = '';

// 確認資料是從表單按下送出按鈕傳來的。
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // 如果不是表單送來的，就提示使用者先回去填表單。
    $error = '請先從 BMI 表單輸入身高和體重。';
} else {
    // 先檢查表單有沒有送來身高。
    if (isset($_POST['height'])) {
        // 有收到身高，就把它轉成數字。
        $height = (float) $_POST['height'];
    } else {
        // 沒有收到身高，就先設定成 0。
        $height = 0;
    }

    // 再檢查表單有沒有送來體重。
    if (isset($_POST['weight'])) {
        // 有收到體重，就把它轉成數字。
        $weight = (float) $_POST['weight'];
    } else {
        // 沒有收到體重，就先設定成 0。
        $weight = 0;
    }

    // 身高或體重小於等於 0 都不能用來計算。
    if ($height <= 0 || $weight <= 0) {
        $error = '請輸入大於 0 的身高和體重。';
    } else {
        // 表單的身高單位是公分，BMI 公式需要公尺，所以除以 100。
        $heightInMeters = $height / 100;

        // BMI 公式：體重（公斤）除以身高（公尺）的平方。
        $bmi = $weight / ($heightInMeters * $heightInMeters);

        // 依照 BMI 數值，選擇要顯示的體位說明。
        if ($bmi < 18.5) {
            $result = '體重過輕';
        } elseif ($bmi < 24) {
            $result = '健康體位';
        } elseif ($bmi < 27) {
            $result = '體重過重';
        } else {
            $result = '肥胖';
        }
    }
}
?>
<!DOCTYPE html>
<!-- 以下是瀏覽器顯示的結果網頁。 -->
<html lang="zh-Hant">

<head>
    <!-- 設定文字編碼，避免中文顯示錯誤。 -->
    <meta charset="UTF-8">
    <!-- 讓網頁在手機上也能依螢幕大小顯示。 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI 計算結果</title>
</head>

<body>
    <h2>BMI 計算結果</h2>

    <!-- 有錯誤就顯示錯誤；沒有錯誤才顯示 BMI 和體位說明。 -->
    <?php if ($error !== ''): ?>
        <!-- htmlspecialchars 會安全地把文字顯示在網頁上。 -->
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <!-- number_format($bmi, 2) 讓 BMI 顯示到小數點後兩位。 -->
        <p>你的 BMI：<?php echo number_format($bmi, 2); ?></p>
        <!-- 顯示剛才依 BMI 數值選出的體位說明。 -->
        <p><?php echo htmlspecialchars($result, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <!-- 提供連結，讓使用者可以回到輸入表單。 -->
    <p><a href="20261109_02.php">回到表單</a></p>
</body>

</html>
