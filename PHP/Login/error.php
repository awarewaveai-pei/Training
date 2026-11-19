<?php

$errors = [
    "invalid_login" => [
        "title" => "登入失敗",
        "message" => "電子郵件或密碼錯誤，請再試一次。",
        "back" => "login.php",
        "back_label" => "返回登入",
    ],
    "invalid_registration" => [
        "title" => "註冊資料有誤",
        "message" => "請確認資料都已填寫，且密碼至少 8 個字元並與確認密碼相同。",
        "back" => "login.php?tab=register",
        "back_label" => "返回註冊",
    ],
    "email_exists" => [
        "title" => "電子郵件已註冊",
        "message" => "這個電子郵件已經建立帳戶，請改為登入。",
        "back" => "login.php",
        "back_label" => "前往登入",
    ],
    "service_error" => [
        "title" => "系統暫時無法使用",
        "message" => "系統暫時無法處理要求，請稍後再試。",
        "back" => "login.php",
        "back_label" => "返回登入",
    ],
];

$error = $errors[$_GET["type"] ?? ""] ?? $errors["service_error"];
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3f6fb">
    <title><?= htmlspecialchars($error["title"], ENT_QUOTES, "UTF-8") ?></title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(circle at 15% 20%, rgba(34, 211, 238, .12), transparent 36%),
                radial-gradient(circle at 85% 80%, rgba(99, 102, 241, .12), transparent 36%),
                #f3f6fb;
            color: #172338;
            font-family: "Segoe UI", "Noto Sans TC", sans-serif;
        }

        main {
            width: min(100%, 440px);
            padding: 42px;
            border: 1px solid #e1e8f0;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(36, 57, 86, .12), 0 0 36px rgba(34, 211, 238, .05);
            text-align: center;
        }

        .error-mark {
            display: grid;
            width: 56px;
            height: 56px;
            place-items: center;
            margin: 0 auto 22px;
            border-radius: 18px;
            background: linear-gradient(135deg, #22d3ee, #6366f1);
            color: #fff;
            box-shadow: 0 8px 28px rgba(34, 211, 238, .2);
            font-size: 28px;
            font-weight: 700;
        }

        h1 {
            margin: 0;
            font-size: 25px;
        }

        p {
            margin: 12px 0 26px;
            color: #68778c;
            font-size: 15px;
            line-height: 1.7;
        }

        a {
            display: block;
            padding: 15px;
            border-radius: 11px;
            background: linear-gradient(105deg, #06b6d4 0%, #22d3ee 45%, #6366f1 100%);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            filter: brightness(1.08);
        }

        @media (max-width: 480px) {
            main {
                padding: 34px 25px;
            }
        }
    </style>
</head>

<body>
    <main>
        <div class="error-mark" aria-hidden="true">!</div>
        <h1><?= htmlspecialchars($error["title"], ENT_QUOTES, "UTF-8") ?></h1>
        <p><?= htmlspecialchars($error["message"], ENT_QUOTES, "UTF-8") ?></p>
        <a href="<?= htmlspecialchars($error["back"], ENT_QUOTES, "UTF-8") ?>">
            <?= htmlspecialchars($error["back_label"], ENT_QUOTES, "UTF-8") ?>
        </a>
    </main>
</body>

</html>
