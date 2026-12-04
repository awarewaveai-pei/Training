<?php

session_start();

if (!isset($_SESSION["user_id"], $_SESSION["user_name"], $_SESSION["login_at"])) {
    header("Location: login.php");
    exit;
}

$userName = htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, "UTF-8");
$userEmail = htmlspecialchars($_SESSION["user_email"] ?? "", ENT_QUOTES, "UTF-8");
$loginAt = htmlspecialchars($_SESSION["login_at"], ENT_QUOTES, "UTF-8");
$loginAtIso = htmlspecialchars(str_replace(" ", "T", $_SESSION["login_at"]), ENT_QUOTES, "UTF-8");
preg_match('/^./us', $_SESSION["user_name"], $initialMatch);
$initial = htmlspecialchars(
    $initialMatch[0] ?? "U",
    ENT_QUOTES,
    "UTF-8"
);
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3f6fb">
    <title>會員中心</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 32px 20px;
            background:
                radial-gradient(circle at 15% 50%, rgba(34, 211, 238, .12), transparent 34%),
                radial-gradient(circle at 88% 55%, rgba(99, 102, 241, .12), transparent 34%),
                #f3f6fb;
            color: #172338;
            font-family: "Segoe UI", "Noto Sans TC", sans-serif;
        }

        .member-card {
            width: min(100%, 680px);
            padding: 34px 36px 32px;
            border: 1px solid #e1e8f0;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(36, 57, 86, .12), 0 0 36px rgba(34, 211, 238, .05);
            text-align: center;
        }

        .avatar {
            display: grid;
            width: 82px;
            height: 82px;
            place-items: center;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, #22d3ee, #6366f1);
            box-shadow: 0 8px 28px rgba(34, 211, 238, .2);
            color: #fff;
            font-size: 34px;
            font-weight: 700;
        }

        h1 {
            margin: 0;
            font-size: 24px;
        }

        .subtitle {
            margin: 7px 0 28px;
            color: #68778c;
            font-size: 14px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            text-align: left;
        }

        .detail {
            min-width: 0;
            padding: 16px;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            background: #f7f9fc;
        }

        .detail-label {
            display: block;
            margin-bottom: 6px;
            color: #718096;
            font-size: 12px;
        }

        .detail-value {
            display: block;
            overflow-wrap: anywhere;
            color: #334258;
            font-size: 14px;
            font-weight: 700;
        }

        .online {
            color: #087e83;
        }

        .online::before {
            content: "";
            display: inline-block;
            width: 8px;
            height: 8px;
            margin: 0 7px 1px 0;
            border-radius: 50%;
            background: linear-gradient(135deg, #22d3ee, #6366f1);
        }

        .logout-form {
            margin-top: 24px;
        }

        .logout-button {
            min-width: 132px;
            min-height: 44px;
            padding: 0 20px;
            border: 1px solid #dce4ee;
            border-radius: 10px;
            background: #fff;
            color: #4b54bc;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
        }

        .logout-button:hover {
            background: #f0f3fa;
        }

        @media (max-width: 600px) {
            .member-card {
                padding: 30px 22px 24px;
            }

            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <main class="member-card">
        <div class="avatar" aria-hidden="true"><?= $initial ?></div>
        <h1>Hi, <?= $userName ?></h1>
        <p class="subtitle">這是您的會員中心</p>

        <section class="details" aria-label="會員資訊">
            <div class="detail">
                <span class="detail-label">帳號</span>
                <span class="detail-value"><?= $userEmail ?></span>
            </div>
            <div class="detail">
                <span class="detail-label">登入時間</span>
                <time class="detail-value" datetime="<?= $loginAtIso ?>"><?= $loginAt ?></time>
            </div>
            <div class="detail">
                <span class="detail-label">會員狀態</span>
                <span class="detail-value online">已登入</span>
            </div>
        </section>

        <form class="logout-form" action="api/chk_logout.php" method="post">
            <button class="logout-button" type="submit">登出</button>
        </form>
    </main>
</body>

</html>
