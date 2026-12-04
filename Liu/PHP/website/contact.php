<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = '聯絡我們';
$activePage = 'contact';
$errors = [];
$name = '';
$email = '';
$subject = '';
$message = '';
$topics = ['商品諮詢', '訂單與配送', '會員帳號', '合作提案', '其他問題'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach (['name', 'email', 'subject', 'message'] as $field) {
        $$field = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }
    if ($name === '' || mb_strlen($name) > 100) $errors[] = '請輸入姓名，最多 100 個字。';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) $errors[] = '請輸入有效的電子郵件。';
    if (!in_array($subject, $topics, true)) $errors[] = '請選擇詢問主題。';
    if ($message === '' || mb_strlen($message) > 5000) $errors[] = '請填寫訊息內容，最多 5,000 個字。';
    if (($_POST['privacy_consent'] ?? '') !== '1') $errors[] = '請閱讀隱私權政策並同意我們處理本次聯絡資料。';
    if (time() - (int) ($_SESSION['contact_sent_at'] ?? 0) < 60) $errors[] = '訊息已送出，請稍候一分鐘再傳送。';

    if ($errors === []) {
        try {
            $query = database()->prepare('INSERT INTO contact_messages (name, email, subject, message, privacy_version) VALUES (?, ?, ?, ?, ?)');
            $query->execute([$name, $email, $subject, $message, '2026-11-19']);
            $_SESSION['contact_sent_at'] = time();
            $_SESSION['contact_success'] = '您的訊息已送出，感謝您與森息聯絡。';
            redirect('contact.php');
        } catch (Throwable $error) {
            error_log('Contact form: ' . $error->getMessage());
            $errors[] = '目前無法送出訊息，請稍後再試。';
        }
    }
}
$success = $_SESSION['contact_success'] ?? null;
unset($_SESSION['contact_success']);
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="contact-page">
<section class="contact-heading">
        <p class="eyebrow">CONTACT US</p>
        <h1>讓我們聽見您的聲音。</h1>
        <p>關於植物香氣、訂單或合作的想法，歡迎寫信告訴我們。</p>
    </section>
    <div class="contact-layout">
        <aside class="contact-note">
            <p class="eyebrow">WE ARE HERE FOR YOU</p>
            <h2>每一個提問，<br>都值得被好好聆聽。</h2>
            <p>請留下您的姓名、電子郵件與訊息，方便我們了解您的需求並回覆。</p>
            <p>若詢問訂單，請在訊息中提供訂單編號。請勿填寫密碼、信用卡號等敏感資料。</p>
            <a class="text-link" href="privacy.php">了解會員隱私權政策</a>
        </aside>
        <section class="contact-panel" aria-label="聯絡表單">
            <?php if (is_string($success)): ?><div class="notice notice-info" role="status"><?= h($success) ?></div><?php endif; ?>
            <?php foreach ($errors as $error): ?><div class="notice notice-error" role="alert"><?= h($error) ?></div><?php endforeach; ?>
            <form class="account-form contact-form" action="contact.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <label for="contact-name">姓名（必填）</label>
                <input id="contact-name" name="name" autocomplete="name" maxlength="100" value="<?= h($name) ?>" required>
                <label for="contact-email">電子郵件（必填）</label>
                <input id="contact-email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= h($email) ?>" required>
                <label for="contact-subject">詢問主題（必填）</label>
                <select id="contact-subject" name="subject" required>
                    <option value="">請選擇主題</option>
                    <?php foreach ($topics as $topic): ?><option value="<?= h($topic) ?>" <?= $subject === $topic ? 'selected' : '' ?>><?= h($topic) ?></option><?php endforeach; ?>
                </select>
                <label for="contact-message">訊息內容（必填）</label>
                <textarea id="contact-message" name="message" rows="7" maxlength="5000" placeholder="請告訴我們您需要的協助……" required><?= h($message) ?></textarea>
                <label class="consent-row"><input type="checkbox" name="privacy_consent" value="1" required <?= ($_POST['privacy_consent'] ?? '') === '1' ? 'checked' : '' ?>><span>我已閱讀<a href="privacy.php" target="_blank" rel="noopener">隱私權政策</a>（另開分頁），並同意為處理本次詢問使用上述資料。</span></label>
                <button class="button button-dark" type="submit">送出訊息 <span aria-hidden="true">→</span></button>
            </form>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
