<?php
require_once __DIR__ . '/includes/init.php';

if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    redirect('member.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $submittedEmail = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = is_string($submittedEmail) ? trim($submittedEmail) : '';
    $password = is_string($password) ? $password : '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || $password === '' || strlen($password) > 72) {
        $errors[] = '請輸入有效的電子郵件與密碼。';
    } else {
        try {
            $statement = database()->prepare('SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1');
            $statement->execute(['email' => $email]);
            $user = $statement->fetch();
        } catch (PDOException $error) {
            error_log('Website login database error: ' . $error->getMessage());
            $errors[] = '目前無法登入，請稍後再試。';
            $user = false;
        } catch (RuntimeException $error) {
            error_log('Website login configuration error: ' . $error->getMessage());
            $errors[] = '目前無法登入，請稍後再試。';
            $user = false;
        }

        $authenticated = $user && password_verify($password, $user['password_hash']);
        if ($authenticated) {
            session_regenerate_id(true);
            unset($_SESSION['csrf_token']);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'login_at' => date(DATE_ATOM),
            ];
            flash('登入成功，歡迎回來！');
            redirect('index.php');
        }
        if ($errors === []) {
            $errors[] = '電子郵件或密碼不正確。';
        }
    }
}

$pageTitle = '會員登入';
$activePage = 'login';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="form-page">
    <section class="form-panel">
        <p class="eyebrow">WELCOME BACK</p>
        <h1>登入會員</h1>
        <p class="form-intro">登入後即可查看會員資料與精油購物袋。</p>
        <?php if ($message = get_flash()): ?>
            <div class="notice notice-info" role="status"><?= h($message) ?></div>
        <?php endif; ?>
        <?php foreach ($errors as $error): ?>
            <div class="notice notice-error" role="alert"><?= h($error) ?></div>
        <?php endforeach; ?>
        <form class="account-form" method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <label for="email">電子郵件</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= h($email) ?>" required>
            <label for="password">密碼</label>
            <input id="password" name="password" type="password" autocomplete="current-password" maxlength="72" required>
            <button class="button button-dark button-full" type="submit">登入</button>
        </form>
        <p class="form-switch"><a href="forgot_password.php">忘記密碼？</a></p>
        <p class="form-switch"><a class="button button-outline button-full" href="google_login.php">使用 Google 帳號登入</a></p>
        <p class="form-switch">還沒有帳號？ <a href="register.php">立即註冊</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
