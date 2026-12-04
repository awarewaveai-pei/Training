<?php
require_once __DIR__.'/includes/auth.php';
if (isset($_SESSION['user'])) redirect('member.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    if (($_POST['privacy_consent'] ?? '') !== '1') $error = '請閱讀並同意隱私權政策。';
    elseif (!getenv('GOOGLE_CLIENT_ID') || !getenv('GOOGLE_CLIENT_SECRET') || !getenv('WEBSITE_URL') || !extension_loaded('curl')) $error = 'Google 登入尚未完成設定，請使用電子郵件登入。';
    else {
        $_SESSION['google_oauth'] = ['state'=>bin2hex(random_bytes(32)), 'time'=>time()];
        redirect('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id'=>getenv('GOOGLE_CLIENT_ID'), 'redirect_uri'=>app_url().'/google_callback.php',
            'response_type'=>'code', 'scope'=>'openid email profile', 'state'=>$_SESSION['google_oauth']['state'], 'prompt'=>'select_account'
        ]));
    }
}
$pageTitle='Google 帳號登入'; $activePage='login'; require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="form-page"><section class="form-panel"><p class="eyebrow">GOOGLE SIGN IN</p><h1>Google 帳號登入</h1>
<p class="form-intro">首次登入將建立會員，取得您的姓名、電子郵件及 Google 帳號識別碼。</p>
<?php if ($error): ?><div class="notice notice-error" role="alert"><?= h($error) ?></div><?php endif; ?>
<form class="account-form" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
<label class="consent-row"><input type="checkbox" name="privacy_consent" value="1" required><span>我已閱讀並同意<a href="privacy.php" target="_blank" rel="noopener">會員隱私權政策</a>（另開分頁）</span></label>
<button class="button button-dark" type="submit">繼續使用 Google</button></form><p class="form-switch"><a href="login.php">返回登入</a></p></section></main>
<?php require __DIR__.'/includes/footer.php'; ?>
