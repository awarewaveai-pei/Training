<?php
session_start();

if (isset($_SESSION["user_id"], $_SESSION["user_name"], $_SESSION["login_at"])) {
    header("Location: user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3f6fb">
    <title>登入／註冊</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Segoe UI", "Noto Sans TC", sans-serif;
            color: #172338;
            background: #f3f6fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 32px 18px;
            background:
                radial-gradient(circle at 12% 18%, rgba(34, 211, 238, .12), transparent 32%),
                radial-gradient(circle at 90% 85%, rgba(99, 102, 241, .12), transparent 34%),
                #f3f6fb;
        }

        .login-card {
            width: min(100%, 440px);
            padding: 44px 42px 38px;
            border: 1px solid #e1e8f0;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(36, 57, 86, .12), 0 0 36px rgba(34, 211, 238, .05);
        }

        .brand-mark {
            display: grid;
            width: 52px;
            height: 52px;
            place-items: center;
            margin-bottom: 28px;
            border-radius: 16px;
            background: linear-gradient(135deg, #22d3ee, #6366f1);
            box-shadow: 0 8px 24px rgba(34, 211, 238, .2);
            color: #fff;
            font-size: 24px;
            font-weight: 700;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: .04em;
        }

        .intro {
            margin: 10px 0 30px;
            color: #68778c;
            font-size: 15px;
            line-height: 1.7;
        }

        .status-message {
            margin: -12px 0 22px;
            padding: 11px 13px;
            border: 1px solid #cceef2;
            border-radius: 10px;
            background: #effbfc;
            color: #245c68;
            font-size: 14px;
            line-height: 1.5;
        }

        .auth-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            margin-bottom: 26px;
            padding: 5px;
            border-radius: 12px;
            background: #eef2f8;
        }

        .auth-tab {
            min-height: 42px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #66758a;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
        }

        .auth-tab[aria-selected="true"] {
            background: #fff;
            color: #4b54bc;
            box-shadow: inset 0 -2px #22d3ee;
        }

        [hidden] {
            display: none !important;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #334258;
            font-size: 14px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border: 1px solid #dce4ee;
            border-radius: 11px;
            outline: none;
            background: #fbfcfe;
            color: #172338;
            font: inherit;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        input::placeholder {
            color: #8995a6;
        }

        input[type="text"]:focus,
        input[type="password"]:focus,
        input[type="email"]:focus {
            border-color: #22d3ee;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(34, 211, 238, .13);
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 68px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            padding: 6px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #4b54bc;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            margin: 3px 0 24px;
            color: #64748b;
            font-size: 13px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #22d3ee;
        }

        .submit-button {
            width: 100%;
            min-height: 52px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(105deg, #06b6d4 0%, #22d3ee 45%, #6366f1 100%);
            box-shadow: 0 10px 26px rgba(34, 211, 238, .2);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 16px;
            font-weight: 700;
            transition: transform .2s, box-shadow .2s;
        }

        .submit-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 13px 30px rgba(99, 102, 241, .3);
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 34px 25px 30px;
                border-radius: 20px;
            }
        }
    </style>
</head>

<body>
    <main class="login-card">
        <div class="brand-mark" aria-hidden="true">L</div>
        <h1 id="auth-title">歡迎回來</h1>
        <p class="intro" id="auth-intro">登入你的帳戶，繼續使用我們的服務。</p>
        <?php
        $statusMessages = [
            "registered" => "註冊成功，請使用新帳號登入。",
            "login_success" => "登入成功。",
        ];
        $status = $_GET["status"] ?? "";
        if (isset($statusMessages[$status])) {
            echo '<p class="status-message" role="status">'
                . htmlspecialchars($statusMessages[$status], ENT_QUOTES, "UTF-8")
                . "</p>";
        }
        ?>

        <div class="auth-tabs" role="tablist" aria-label="選擇登入或註冊">
            <button class="auth-tab" id="login-tab" type="button" role="tab" aria-selected="true" aria-controls="login-panel">
                登入
            </button>
            <button class="auth-tab" id="register-tab" type="button" role="tab" aria-selected="false" aria-controls="register-panel" tabindex="-1">
                註冊
            </button>
        </div>

        <section id="login-panel" role="tabpanel" aria-labelledby="login-tab">
            <form action="api/chk_login.php" method="post">
                <div class="field">
                    <label for="email">電子郵件</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="請輸入電子郵件"
                        autocomplete="username"
                        required>
                </div>

                <div class="field">
                    <label for="password">密碼</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="請輸入密碼"
                            autocomplete="current-password"
                            required>
                        <button class="toggle-password" type="button" aria-controls="password" aria-pressed="false">
                            顯示
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember" for="remember">
                        <input type="checkbox" id="remember" name="remember" value="1">
                        記住我
                    </label>
                </div>

                <button class="submit-button" type="submit">登入</button>
            </form>
        </section>

        <section id="register-panel" role="tabpanel" aria-labelledby="register-tab" hidden>
            <form action="api/chk_register.php" method="post">
                <div class="field">
                    <label for="register-name">姓名</label>
                    <input type="text" id="register-name" name="name" placeholder="請輸入姓名" autocomplete="name" required>
                </div>

                <div class="field">
                    <label for="register-email">電子郵件</label>
                    <input type="email" id="register-email" name="email" placeholder="name@example.com" autocomplete="email" required>
                </div>

                <div class="field">
                    <label for="register-password">設定密碼</label>
                    <input type="password" id="register-password" name="password" placeholder="至少 8 個字元" autocomplete="new-password" minlength="8" required>
                </div>

                <div class="field">
                    <label for="confirm-password">確認密碼</label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="再次輸入密碼" autocomplete="new-password" minlength="8" required>
                </div>

                <button class="submit-button" type="submit">建立帳戶</button>
            </form>
        </section>
    </main>

    <script>
        const loginTab = document.querySelector("#login-tab");
        const registerTab = document.querySelector("#register-tab");
        const loginPanel = document.querySelector("#login-panel");
        const registerPanel = document.querySelector("#register-panel");
        const authTitle = document.querySelector("#auth-title");
        const authIntro = document.querySelector("#auth-intro");

        function selectAuthTab(tab) {
            const showLogin = tab === "login";

            loginTab.setAttribute("aria-selected", String(showLogin));
            loginTab.tabIndex = showLogin ? 0 : -1;
            registerTab.setAttribute("aria-selected", String(!showLogin));
            registerTab.tabIndex = showLogin ? -1 : 0;
            loginPanel.hidden = !showLogin;
            registerPanel.hidden = showLogin;
            authTitle.textContent = showLogin ? "歡迎回來" : "建立帳戶";
            authIntro.textContent = showLogin
                ? "登入你的帳戶，繼續使用我們的服務。"
                : "填寫以下資料，加入我們。";
        }

        loginTab.addEventListener("click", () => selectAuthTab("login"));
        registerTab.addEventListener("click", () => selectAuthTab("register"));

        document.querySelector(".auth-tabs").addEventListener("keydown", (event) => {
            if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
                event.preventDefault();
                const nextTab = document.activeElement === loginTab ? registerTab : loginTab;
                nextTab.focus();
                nextTab.click();
            }
        });

        const passwordInput = document.querySelector("#password");
        const togglePassword = document.querySelector(".toggle-password");

        togglePassword.addEventListener("click", () => {
            const shouldShowPassword = passwordInput.type === "password";
            passwordInput.type = shouldShowPassword ? "text" : "password";
            togglePassword.textContent = shouldShowPassword ? "隱藏" : "顯示";
            togglePassword.setAttribute("aria-pressed", String(shouldShowPassword));
        });

        const registerPassword = document.querySelector("#register-password");
        const confirmPassword = document.querySelector("#confirm-password");

        function validatePasswordMatch() {
            confirmPassword.setCustomValidity(
                confirmPassword.value && confirmPassword.value !== registerPassword.value
                    ? "兩次輸入的密碼不一致"
                    : ""
            );
        }

        registerPassword.addEventListener("input", validatePasswordMatch);
        confirmPassword.addEventListener("input", validatePasswordMatch);

        if (new URLSearchParams(window.location.search).get("tab") === "register") {
            selectAuthTab("register");
        }
    </script>
</body>

</html>