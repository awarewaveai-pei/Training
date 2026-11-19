<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI 計算工具</title>
</head>

<body>
    <h2>BMI 計算工具</h2>

    <form action="20261109_02_result.php" method="post">
        <label for="height">身高（公分）：</label>
        <input type="number" id="height" name="height" min="0.01" step="any" required>

        <br><br>

        <label for="weight">體重（公斤）：</label>
        <input type="number" id="weight" name="weight" min="0.01" step="any" required>

        <br><br>

        <button type="submit">計算 BMI</button>
    </form>
</body>

</html>
