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
    <link rel="stylesheet" href="../style.css">
</head>

<body class="login-page">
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

        <div class="auth-tabs" data-active="login" role="tablist" aria-label="選擇登入或註冊">
            <button class="auth-tab" id="login-tab" type="button" role="tab" aria-selected="true" aria-controls="login-panel">
                登入
            </button>
            <button class="auth-tab" id="register-tab" type="button" role="tab" aria-selected="false" aria-controls="register-panel" tabindex="-1">
                註冊
            </button>
        </div>

        <section class="auth-panel" id="login-panel" role="tabpanel" aria-labelledby="login-tab">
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

        <section class="auth-panel" id="register-panel" role="tabpanel" aria-labelledby="register-tab" hidden>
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
        const authTabs = document.querySelector(".auth-tabs");

        function animateText(element, text) {
            element.textContent = text;
            element.classList.remove("is-changing");
            void element.offsetWidth;
            element.classList.add("is-changing");
            element.addEventListener("animationend", () => element.classList.remove("is-changing"), {
                once: true
            });
        }

        function selectAuthTab(tab) {
            const showLogin = tab === "login";
            const activePanel = showLogin ? loginPanel : registerPanel;
            const inactivePanel = showLogin ? registerPanel : loginPanel;

            loginTab.setAttribute("aria-selected", String(showLogin));
            loginTab.tabIndex = showLogin ? 0 : -1;
            registerTab.setAttribute("aria-selected", String(!showLogin));
            registerTab.tabIndex = showLogin ? -1 : 0;
            authTabs.dataset.active = showLogin ? "login" : "register";
            inactivePanel.hidden = true;
            activePanel.hidden = false;
            activePanel.classList.remove("is-entering");
            void activePanel.offsetWidth;
            activePanel.classList.add("is-entering");
            const clearPanelAnimation = (event) => {
                if (event.target === activePanel) {
                    activePanel.classList.remove("is-entering");
                    activePanel.removeEventListener("animationend", clearPanelAnimation);
                }
            };
            activePanel.addEventListener("animationend", clearPanelAnimation);
            animateText(authTitle, showLogin ? "歡迎回來" : "建立帳戶");
            animateText(authIntro, showLogin ?
                "登入你的帳戶，繼續使用我們的服務。" :
                "填寫以下資料，加入我們。");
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
            togglePassword.classList.remove("is-toggling");
            void togglePassword.offsetWidth;
            togglePassword.classList.add("is-toggling");
            togglePassword.addEventListener("animationend", () => togglePassword.classList.remove("is-toggling"), {
                once: true
            });
        });

        const registerPassword = document.querySelector("#register-password");
        const confirmPassword = document.querySelector("#confirm-password");

        function validatePasswordMatch() {
            confirmPassword.setCustomValidity(
                confirmPassword.value && confirmPassword.value !== registerPassword.value ?
                "兩次輸入的密碼不一致" :
                ""
            );
            updateFieldState(confirmPassword);
        }

        registerPassword.addEventListener("input", validatePasswordMatch);
        confirmPassword.addEventListener("input", validatePasswordMatch);

        function updateFieldState(input) {
            const field = input.closest(".field");
            if (!field) {
                return;
            }

            field.classList.toggle("is-valid", input.value !== "" && input.validity.valid);
            field.classList.toggle("is-invalid", input.value !== "" && !input.validity.valid);
        }

        document.querySelectorAll(".auth-panel form").forEach((form) => {
            form.addEventListener("invalid", (event) => {
                const field = event.target.closest(".field");
                if (!field) {
                    return;
                }

                field.classList.remove("is-invalid");
                void field.offsetWidth;
                field.classList.add("is-invalid");
            }, true);

            form.addEventListener("input", (event) => {
                if (event.target instanceof HTMLInputElement) {
                    updateFieldState(event.target);
                }
            });

            form.addEventListener("submit", () => {
                const submitButton = form.querySelector(".submit-button");
                if (submitButton) {
                    submitButton.classList.add("is-submitting");
                    submitButton.setAttribute("aria-busy", "true");
                    submitButton.disabled = true;
                }
            });
        });

        if (new URLSearchParams(window.location.search).get("tab") === "register") {
            selectAuthTab("register");
        }
    </script>
</body>

</html>