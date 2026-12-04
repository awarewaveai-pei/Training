<?php
require_once __DIR__.'/includes/auth.php';
header('Cache-Control: no-store');
$flow=$_SESSION['google_oauth'] ?? null; unset($_SESSION['google_oauth']);
try {
    if (!is_array($flow) || time()-$flow['time']>600 || !is_string($_GET['state'] ?? null) || !hash_equals($flow['state'], $_GET['state']) || !is_string($_GET['code'] ?? null)) throw new RuntimeException('Invalid OAuth response');
    $tokens=google_request('https://oauth2.googleapis.com/token', ['code'=>$_GET['code'], 'client_id'=>getenv('GOOGLE_CLIENT_ID'), 'client_secret'=>getenv('GOOGLE_CLIENT_SECRET'), 'redirect_uri'=>app_url().'/google_callback.php', 'grant_type'=>'authorization_code']);
    if (!is_string($tokens['access_token'] ?? null)) throw new RuntimeException('Missing access token');
    $profile=google_request('https://openidconnect.googleapis.com/v1/userinfo', null, $tokens['access_token']);
    if (($profile['email_verified'] ?? false)!==true || !is_string($profile['sub'] ?? null) || !is_string($profile['email'] ?? null) || !filter_var($profile['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid profile');
    $pdo=database(); $pdo->beginTransaction();
    $q=$pdo->prepare('SELECT users.* FROM users JOIN google_accounts ON users.id=google_accounts.user_id WHERE subject=?'); $q->execute([$profile['sub']]); $user=$q->fetch();
    if (!$user) {
        $q=$pdo->prepare('SELECT id FROM users WHERE email=?'); $q->execute([$profile['email']]);
        if ($q->fetch()) throw new RuntimeException('Email already registered; use password login');
        $name=is_string($profile['name'] ?? null) ? $profile['name'] : $profile['email'];
        $q=$pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)'); $q->execute([$name,$profile['email'],password_hash(bin2hex(random_bytes(32)),PASSWORD_DEFAULT)]);
        $id=(int)$pdo->lastInsertId();
        $q=$pdo->prepare('INSERT INTO google_accounts(subject,user_id) VALUES(?,?)'); $q->execute([$profile['sub'],$id]);
        $user=['id'=>$id,'name'=>$name,'email'=>$profile['email']];
    }
    consent((int)$user['id']); $pdo->commit();
    session_regenerate_id(true); unset($_SESSION['csrf_token']);
    $_SESSION['user']=['id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'login_at'=>date(DATE_ATOM)]; redirect('member.php');
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Google login: '.$e->getMessage());
    flash('Google 登入未完成。若此信箱已註冊，請使用原密碼登入或重設密碼。'); redirect('login.php');
}
