<?php

declare(strict_types=1);

session_start();

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function characterCount(string $value): int
{
    $count = preg_match_all('/./us', $value, $matches);
    return $count === false ? PHP_INT_MAX : $count;
}

function truncateCharacters(string $value, int $limit): string
{
    $matched = preg_match('/^.{0,' . $limit . '}/us', $value, $matches);
    return $matched === 1 ? $matches[0] : '';
}

$pages = [
    'calendar' => ['01', '萬年曆'],
    'session' => ['02', 'SESSION'],
    'include' => ['03', '切檔'],
    'database' => ['04', '資料庫'],
    'weekday' => ['05', '萬年曆'],
    'date-diff' => ['06', '萬年曆'],
];

$page = isset($_GET['page']) && is_string($_GET['page']) ? $_GET['page'] : '';
if ($page === 'calendar') {
    header('Location: calendar/index.php');
    exit;
}

$isHome = $page === '' || !isset($pages[$page]);
$current = $isHome ? null : $pages[$page];
$baseUrl = strtok($_SERVER['REQUEST_URI'] ?? '/index.php', '?');
$baseUrl = is_string($baseUrl) && $baseUrl !== '' ? $baseUrl : '/index.php';
$result = '';
$error = '';

if ($page === 'session' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
    if ($action === 'clear') {
        unset($_SESSION['practice_count'], $_SESSION['practice_note']);
    } elseif ($action === 'save') {
        $note = isset($_POST['note']) && is_string($_POST['note']) ? trim($_POST['note']) : '';
        $_SESSION['practice_note'] = truncateCharacters($note, 200);
        $_SESSION['practice_count'] = (int) ($_SESSION['practice_count'] ?? 0) + 1;
    }
}

if ($page === 'database') {
    try {
        if (!extension_loaded('pdo_sqlite')) {
            throw new RuntimeException('目前 PHP 尚未啟用 PDO SQLite，請在 php.ini 啟用 pdo_sqlite 後再試。');
        }

        $dataDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'data';
        if (!is_dir($dataDirectory) && !mkdir($dataDirectory, 0775, true) && !is_dir($dataDirectory)) {
            throw new RuntimeException('無法建立 data 資料夾，請確認 PHP 對專案目錄有寫入權限。');
        }

        $database = new PDO('sqlite:' . $dataDirectory . DIRECTORY_SEPARATOR . 'practice.sqlite');
        $database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $database->exec(
            'CREATE TABLE IF NOT EXISTS notes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )'
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
            if ($action === 'add') {
                $title = isset($_POST['title']) && is_string($_POST['title']) ? trim($_POST['title']) : '';
                if ($title === '' || characterCount($title) > 80) {
                    $error = '請輸入 1 到 80 個字的資料名稱。';
                } else {
                    $statement = $database->prepare('INSERT INTO notes (title) VALUES (:title)');
                    $statement->execute(['title' => $title]);
                    $result = '資料已新增。';
                }
            } elseif ($action === 'delete' && isset($_POST['id']) && is_string($_POST['id'])) {
                $statement = $database->prepare('DELETE FROM notes WHERE id = :id');
                $statement->execute(['id' => (int) $_POST['id']]);
                $result = '資料已刪除。';
            }
        }

        $notes = $database->query('SELECT id, title, created_at FROM notes ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $exception) {
        error_log('Database exercise error: ' . $exception->getMessage());
        $error = '資料庫操作失敗，請確認 SQLite 設定及 data 資料夾權限。';
        $notes = [];
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
        $notes = [];
    }
}

$weekdayDate = isset($_GET['date']) && is_string($_GET['date']) ? $_GET['date'] : '';
$weekday = null;
if ($page === 'weekday' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $weekdayDate) === 1) {
    [$dateYear, $dateMonth, $dateDay] = array_map('intval', explode('-', $weekdayDate));
    if (checkdate($dateMonth, $dateDay, $dateYear)) {
        $weekday = (new DateTimeImmutable($weekdayDate))->format('l');
    }
}

$dateA = isset($_GET['from']) && is_string($_GET['from']) ? $_GET['from'] : '';
$dateB = isset($_GET['to']) && is_string($_GET['to']) ? $_GET['to'] : '';
$dayDifference = null;
if ($page === 'date-diff' && $dateA !== '' && $dateB !== '') {
    $first = DateTimeImmutable::createFromFormat('!Y-m-d', $dateA);
    $second = DateTimeImmutable::createFromFormat('!Y-m-d', $dateB);
    if ($first !== false && $second !== false && $first->format('Y-m-d') === $dateA && $second->format('Y-m-d') === $dateB) {
        $dayDifference = (int) $first->diff($second)->format('%a');
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#6857e8">
    <title><?= $isHome ? 'PHP 網頁技術' : h($current[1]) . '｜PHP 網頁技術' ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="cosmic-sky" aria-hidden="true">
        <div class="stars">
            <i class="star"></i><i class="star"></i><i class="star"></i><i class="star"></i>
            <i class="star"></i><i class="star"></i><i class="star"></i><i class="star"></i>
            <i class="star"></i><i class="star"></i><i class="star"></i><i class="star"></i>
            <i class="star"></i><i class="star"></i><i class="star"></i><i class="star"></i>
        </div>
        <span class="meteor"></span><span class="meteor"></span>
        <span class="meteor"></span><span class="meteor"></span>
        <span class="meteor"></span><span class="meteor"></span>
        <span class="meteor"></span><span class="meteor"></span>
    </div>
    <header class="hero">
        <h1>PHP 網頁技術</h1>
        <p><?= $isHome ? '課程練習目錄' : '課程練習' ?></p>
    </header>
    <main>
        <?php if ($isHome): ?>
            <nav class="cards" aria-label="課程練習目錄">
                <?php foreach ($pages as $slug => [$number, $label]): ?>
                    <a class="card" href="<?= h($slug === 'calendar' ? 'calendar/index.php' : $baseUrl . '?page=' . rawurlencode($slug)) ?>">
                        <span class="number"><?= h($number) ?></span>
                        <span class="label"><?= h($label) ?></span>
                        <span class="arrow" aria-hidden="true">→</span>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php else: ?>
            <section class="content">
                <a class="back" href="<?= h($baseUrl) ?>">← 回目錄</a>
                <h2><?= h($current[1]) ?></h2>
                <?php if ($page === 'session'): ?>
                    <p class="intro">使用 PHP Session 暫存練習次數與備忘內容，資料會保留在目前瀏覽器的工作階段。</p>
                    <form class="form-row" method="post" action="<?= h($baseUrl . '?page=session') ?>">
                        <label class="wide-label">備忘內容<input type="text" name="note" maxlength="200" value="<?= h((string) ($_SESSION['practice_note'] ?? '')) ?>" placeholder="輸入一段備忘"></label>
                        <button type="submit" name="action" value="save">儲存 Session</button>
                        <button class="secondary" type="submit" name="action" value="clear">清除</button>
                    </form>
                    <div class="notice">儲存次數：<?= (int) ($_SESSION['practice_count'] ?? 0) ?>；目前備忘：<?= h((string) ($_SESSION['practice_note'] ?? '尚未設定')) ?></div>
                <?php elseif ($page === 'include'): ?>
                    <p class="intro">這個頁面示範用 include 將共用內容拆成獨立 PHP 檔案。</p>
                    <div class="notice"><?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'demo-greeting.php'; ?></div>
                    <pre class="code-sample"><code>require __DIR__ . '/includes/demo-greeting.php';</code></pre>
                    <p>將重複使用的版型或功能拆成檔案，能讓程式更好維護。</p>
                <?php elseif ($page === 'database'): ?>
                    <p class="intro">使用 PDO SQLite 新增、讀取與刪除練習資料。</p>
                    <?php if ($error !== ''): ?><div class="notice error"><?= h($error) ?></div><?php endif; ?>
                    <?php if ($result !== ''): ?><div class="notice"><?= h($result) ?></div><?php endif; ?>
                    <?php if ($error === ''): ?>
                        <form class="form-row" method="post" action="<?= h($baseUrl . '?page=database') ?>">
                            <label class="wide-label">資料名稱<input type="text" name="title" maxlength="80" required placeholder="輸入資料名稱"></label>
                            <button type="submit" name="action" value="add">新增資料</button>
                        </form>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>編號</th>
                                        <th>資料名稱</th>
                                        <th>建立時間</th>
                                        <th>操作</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($notes === []): ?>
                                        <tr>
                                            <td colspan="4">目前沒有資料，新增一筆試試看。</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($notes as $note): ?>
                                            <tr>
                                                <td><?= (int) $note['id'] ?></td>
                                                <td><?= h((string) $note['title']) ?></td>
                                                <td><?= h((string) $note['created_at']) ?></td>
                                                <td>
                                                    <form class="inline-form" method="post" action="<?= h($baseUrl . '?page=database') ?>">
                                                        <input type="hidden" name="id" value="<?= (int) $note['id'] ?>">
                                                        <button class="secondary" type="submit" name="action" value="delete">刪除</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                <?php elseif ($page === 'weekday'): ?>
                    <p class="intro">輸入日期，查詢該日是星期幾。</p>
                    <form class="form-row" method="get" action="<?= h($baseUrl) ?>">
                        <input type="hidden" name="page" value="weekday">
                        <label>日期<input type="date" name="date" value="<?= h($weekdayDate) ?>" required></label>
                        <button type="submit">查詢</button>
                    </form>
                    <?php if ($weekday !== null): ?><div class="notice"><?= h($weekdayDate) ?> 是星期<?= h(['Sunday' => '日', 'Monday' => '一', 'Tuesday' => '二', 'Wednesday' => '三', 'Thursday' => '四', 'Friday' => '五', 'Saturday' => '六'][$weekday]) ?>。</div><?php elseif ($weekdayDate !== ''): ?><div class="notice error">請輸入有效日期。</div><?php endif; ?>
                <?php elseif ($page === 'date-diff'): ?>
                    <p class="intro">選擇兩個日期，計算它們相隔幾天。</p>
                    <form class="form-row" method="get" action="<?= h($baseUrl) ?>">
                        <input type="hidden" name="page" value="date-diff">
                        <label>起始日期<input type="date" name="from" value="<?= h($dateA) ?>" required></label>
                        <label>結束日期<input type="date" name="to" value="<?= h($dateB) ?>" required></label>
                        <button type="submit">計算天數</button>
                    </form>
                    <?php if ($dayDifference !== null): ?><div class="notice">兩個日期相隔 <?= $dayDifference ?> 天。</div><?php elseif ($dateA !== '' || $dateB !== ''): ?><div class="notice error">請輸入有效的起始與結束日期。</div><?php endif; ?>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
    <footer>PHP 網頁技術練習</footer>
</body>

</html>