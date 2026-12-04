<?php
require_once __DIR__.'/includes/auth.php';
$message=''; $error=''; $email='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_valid_csrf();
    $email=is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254) $error='請輸入有效的電子郵件。';
    else {
        try {
            $base=app_url(); $sender=getenv('MAIL_FROM') ?: '';
            if (!filter_var($sender,FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/',$sender)) throw new RuntimeException('MAIL_FROM is missing');
            $pdo=database(); $pdo->beginTransaction();
            $key=hash('sha256',strtolower($email));
            $q=$pdo->prepare('SELECT requested_at FROM auth_throttle WHERE key_hash=?'); $q->execute([$key]); $last=$q->fetchColumn();
            if (!$last || time()-(int)$last>=60) {
                $q=$pdo->prepare('INSERT OR REPLACE INTO auth_throttle VALUES(?,?)'); $q->execute([$key,time()]);
                $q=$pdo->prepare('SELECT id FROM users WHERE email=?'); $q->execute([$email]); $id=$q->fetchColumn();
                if ($id) {
                    $token=bin2hex(random_bytes(32));
                    $q=$pdo->prepare('DELETE FROM password_resets WHERE user_id=? OR expires_at<?'); $q->execute([$id,time()]);
                    $q=$pdo->prepare('INSERT INTO password_resets VALUES(?,?,?)'); $q->execute([hash('sha256',$token),$id,time()+1800]);
                    $link=$base.'/reset_password.php?token='.$token;
                    if (!mail($email,'Password reset',"請於 30 分鐘內開啟以下連結重設密碼：\n".$link."\n若非本人提出，請忽略此信。",['From'=>$sender,'Content-Type'=>'text/plain; charset=UTF-8'])) throw new RuntimeException('Mail delivery failed');
                }
            }
            $pdo->commit(); $message='若此信箱已註冊，將收到密碼重設信。請檢查收件匣及垃圾郵件，並稍候再提出申請。';
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            error_log('Password reset request: '.$e->getMessage()); $error='目前無法寄送重設信，請稍後再試。';
        }
    }
}
$pageTitle='忘記密碼'; $activePage='login'; require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="form-page"><section class="form-panel"><p class="eyebrow">RESET PASSWORD</p><h1>忘記密碼</h1><p class="form-intro">輸入註冊信箱，我們會寄送有效時間為 30 分鐘的一次性重設連結。</p>
<?php if ($message): ?><div class="notice notice-info" role="status"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="notice notice-error" role="alert"><?= h($error) ?></div><?php endif; ?>
<form class="account-form" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><label for="email">電子郵件</label><input type="email" id="email" name="email" autocomplete="email" maxlength="254" value="<?= h($email) ?>" required><button class="button button-dark" type="submit">寄送重設連結</button></form><p class="form-switch"><a href="login.php">返回登入</a></p></section></main>
<?php require __DIR__.'/includes/footer.php'; ?>
