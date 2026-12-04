<?php
require_once __DIR__ . '/includes/auth.php';

if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    redirect('member.php');
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $submittedName = $_POST['name'] ?? '';
    $submittedEmail = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $name = is_string($submittedName) ? trim($submittedName) : '';
    $email = is_string($submittedEmail) ? trim($submittedEmail) : '';
    $password = is_string($password) ? $password : '';
    $confirmPassword = is_string($confirmPassword) ? $confirmPassword : '';

    if (($_POST['privacy_consent'] ?? '') !== '1') $errors[] = '請閱讀並同意會員隱私權政策。';
    if ($name === '' || strlen($name) > 100) {
        $errors[] = '請輸入 1 至 100 個位元組的姓名。';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors[] = '請輸入有效的電子郵件地址。';
    }
    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = '密碼長度須為 8 至 72 個字元。';
    }
    if ($password !== $confirmPassword) {
        $errors[] = '兩次輸入的密碼不一致。';
    }

    if ($errors === []) {
        try {
            $pdo = database();
            $check = $pdo->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
            $check->execute(['email' => $email]);
            if ($check->fetchColumn()) {
                $errors[] = '此電子郵件已註冊，請直接登入。';
            } else {
                $insert = $pdo->prepare(
                    'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
                );
                $pdo->beginTransaction();
                $insert->execute([
                    'name' => $name,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                consent((int)$pdo->lastInsertId());
                $pdo->commit();
                flash('註冊完成，請使用帳號登入。');
                redirect('login.php');
            }
        } catch (PDOException $error) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            if ($error->getCode() === '23000') {
                $errors[] = '此電子郵件已註冊，請直接登入。';
            } else {
                error_log('Website registration database error: ' . $error->getMessage());
                $errors[] = '目前無法完成註冊，請稍後再試。';
            }
        } catch (RuntimeException $error) {
            error_log('Website registration configuration error: ' . $error->getMessage());
            $errors[] = '目前無法完成註冊，請稍後再試。';
        }
    }
}

$pageTitle = '建立會員帳號';
$activePage = 'register';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="form-page">
    <section class="form-panel">
        <p class="eyebrow">JOIN OUR COMMUNITY</p>
        <h1>建立會員帳號</h1>
        <p class="form-intro">加入森息，收藏喜歡的植物香氣。</p>
        <?php foreach ($errors as $error): ?>
            <div class="notice notice-error" role="alert"><?= h($error) ?></div>
        <?php endforeach; ?>
        <form class="account-form" method="post" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <label for="name">姓名</label>
            <input id="name" name="name" type="text" autocomplete="name" maxlength="100" value="<?= h($name) ?>" required>
            <label for="email">電子郵件</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= h($email) ?>" required>
            <label for="password">密碼 <span class="field-hint">至少 8 個字元</span></label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <label for="confirm-password">確認密碼</label>
            <input id="confirm-password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <label class="consent-row"><input type="checkbox" name="privacy_consent" value="1" required <?= ($_POST['privacy_consent'] ?? '') === '1' ? 'checked' : '' ?>><span>我已閱讀並同意<a href="privacy.php" target="_blank" rel="noopener">會員隱私權政策</a>（另開分頁）</span></label>
            <button class="button button-dark button-full" type="submit">註冊會員</button>
        </form>
        <p class="form-switch">已經是會員？ <a href="login.php">前往登入</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
