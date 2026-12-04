<?php
require_once __DIR__.'/includes/auth.php';
header('Cache-Control: no-store'); header('Referrer-Policy: no-referrer');
$token=$_POST['token'] ?? $_GET['token'] ?? '';
$token=is_string($token) ? $token : ''; $error=''; $valid=false;
try {
    $pdo=database();
    if (preg_match('/^[a-f0-9]{64}$/D',$token)) {
        $q=$pdo->prepare('SELECT user_id FROM password_resets WHERE token_hash=? AND expires_at>?'); $q->execute([hash('sha256',$token),time()]); $valid=(bool)$q->fetchColumn();
    }
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        require_valid_csrf(); $password=$_POST['password'] ?? ''; $confirm=$_POST['confirm_password'] ?? '';
        if (!$valid) $error='連結無效或已過期，請重新申請。';
        elseif (!is_string($password) || strlen($password)<8 || strlen($password)>72 || $password!==$confirm) $error='密碼須為 8 至 72 位元組，且兩次輸入必須一致。';
        else {
            $pdo->beginTransaction();
            $q=$pdo->prepare('SELECT user_id FROM password_resets WHERE token_hash=? AND expires_at>?'); $q->execute([hash('sha256',$token),time()]); $id=$q->fetchColumn();
            if (!$id) throw new RuntimeException('Token expired');
            $q=$pdo->prepare('DELETE FROM password_resets WHERE user_id=?'); $q->execute([$id]);
            $q=$pdo->prepare('UPDATE users SET password_hash=? WHERE id=?'); $q->execute([password_hash($password,PASSWORD_DEFAULT),$id]); $pdo->commit();
            unset($_SESSION['user']); session_regenerate_id(true); flash('密碼已重設，請使用新密碼登入。'); redirect('login.php');
        }
    }
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Password reset: '.$e->getMessage()); $error='目前無法重設密碼，請重新申請或稍後再試。';
}
$pageTitle='重設密碼'; $activePage='login'; require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="form-page"><section class="form-panel"><h1>重設密碼</h1>
<?php if ($error): ?><div class="notice notice-error" role="alert"><?= h($error) ?></div><?php endif; ?>
<?php if ($valid): ?><form class="account-form" method="post" action="reset_password.php"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="token" value="<?= h($token) ?>"><label for="password">新密碼（8 至 72 位元組）</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required><label for="confirm">再次輸入新密碼</label><input id="confirm" name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required><button class="button button-dark" type="submit">儲存新密碼</button></form>
<?php else: ?><p>此重設連結無效或已過期。</p><?php endif; ?><p class="form-switch"><a href="forgot_password.php">重新申請重設連結</a></p></section></main>
<?php require __DIR__.'/includes/footer.php'; ?>
