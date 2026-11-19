<?php

declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$year = isset($_GET['year']) && is_string($_GET['year']) ? filter_var($_GET['year'], FILTER_VALIDATE_INT) : false;
$month = isset($_GET['month']) && is_string($_GET['month']) ? filter_var($_GET['month'], FILTER_VALIDATE_INT) : false;

if ($year === false || $year < 1 || $year > 9999 || $month === false || $month < 1 || $month > 12) {
    $year = (int) date('Y');
    $month = (int) date('n');
}

$firstDay = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
$offset = (int) $firstDay->format('w');
$daysInMonth = (int) $firstDay->format('t');
$today = date('Y-m-d');
$monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
$weekdays = ['日', '一', '二', '三', '四', '五', '六'];
$selectedDay = substr($today, 0, 7) === sprintf('%04d-%02d', $year, $month) ? (int) date('j') : 1;
$selectedDate = $firstDay->setDate($year, $month, $selectedDay);
$weekendCount = 0;
for ($d = 1; $d <= $daysInMonth; $d++) {
    if ((int) $firstDay->setDate($year, $month, $d)->format('w') % 6 === 0) $weekendCount++;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#183e36">
    <title>日序 DAYFORM — 把日子，過成喜歡的樣子</title>
    <link rel="stylesheet" href="calendar-editorial.css?v=<?= filemtime(__DIR__ . '/calendar-editorial.css') ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-icon" aria-hidden="true">◷</span> 日序 <span class="brand-en">DAYFORM</span></a>
    <nav class="design-switch" aria-label="選擇設計版面">
        <a href="calendar-classic.php?year=<?= $year ?>&amp;month=<?= $month ?>">星際控制台</a>
        <a href="index.php?year=<?= $year ?>&amp;month=<?= $month ?>" aria-current="page">時間編輯誌 <span aria-hidden="true">↗</span></a>
    </nav>
    <a class="home-link" href="index.php">萬年曆首頁 <span aria-hidden="true">↗</span></a>
</header>
<main>
    <section class="intro">
        <div><p class="eyebrow"><span></span> A LITTLE SPACE FOR YOUR EVERYDAY</p><h1>把日子，過成<br><em>喜歡的樣子。</em></h1><p class="intro-copy">在忙碌之間，留一點空白。每一天，都值得好好安排。</p></div>
        <div class="orbital-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="sun"></div><span class="art-caption">MAKE TIME<br>FOR WHAT MATTERS.</span><span class="art-cross">✳</span></div>
    </section>
    <section class="workspace" aria-label="萬年曆">
        <div class="month-panel">
            <div class="calendar-toolbar">
                <div class="month-heading"><span class="month-number"><?= sprintf('%02d', $month) ?></span><div><h2><?= $monthNames[$month - 1] ?></h2><p><?= sprintf('%04d', $year) ?> 年 · <?= $month ?> 月</p></div></div>
                <div class="month-actions"><a class="today-link" href="index.php">回到今天</a><div class="arrows">
                    <?php if ($year === 1 && $month === 1): ?><span class="icon-button disabled" aria-disabled="true">←</span><?php else: ?><a class="icon-button" aria-label="上個月" href="calendar_prev.php?year=<?= $year ?>&amp;month=<?= $month ?>">←</a><?php endif; ?>
                    <?php if ($year === 9999 && $month === 12): ?><span class="icon-button disabled" aria-disabled="true">→</span><?php else: ?><a class="icon-button" aria-label="下個月" href="calendar_next.php?year=<?= $year ?>&amp;month=<?= $month ?>">→</a><?php endif; ?>
                </div></div>
            </div>
            <div class="weekdays"><?php foreach ($weekdays as $i => $name): ?><div class="<?= $i % 6 === 0 ? 'weekend' : '' ?>"><span><?= ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'][$i] ?></span> <?= $name ?></div><?php endforeach; ?></div>
            <div class="dates" style="--weeks: <?= (int) ceil(($offset + $daysInMonth) / 7) ?>">
                <?php for ($blank = 0; $blank < $offset; $blank++): ?><div class="blank" aria-hidden="true"></div><?php endfor; ?>
                <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                    <?php $date = sprintf('%04d-%02d-%02d', $year, $month, $day); $weekday = ($offset + $day - 1) % 7; ?>
                    <button type="button" class="date-cell <?= $weekday % 6 === 0 ? 'weekend' : '' ?> <?= $date === $today ? 'is-today' : '' ?>" data-day="<?= $day ?>" data-weekday="<?= $weekdays[$weekday] ?>" aria-label="<?= $year ?>年<?= $month ?>月<?= $day ?>日 星期<?= $weekdays[$weekday] ?><?= $date === $today ? '，今天' : '' ?>" aria-pressed="<?= $day === $selectedDay ? 'true' : 'false' ?>" <?= $date === $today ? 'aria-current="date"' : '' ?>><span><?= sprintf('%02d', $day) ?></span><?php if ($date === $today): ?><small>今天</small><?php endif; ?></button>
                <?php endfor; ?>
                <?php for ($blank = ($offset + $daysInMonth) % 7; $blank > 0 && $blank < 7; $blank++): ?><div class="blank" aria-hidden="true"></div><?php endfor; ?>
            </div>
            <div class="calendar-bottom"><span><i></i> 今天 <b> / </b> 點選日期，慢慢安排日常</span><span><?= $daysInMonth ?> DAYS, ENDLESS POSSIBILITIES.</span></div>
        </div>
        <aside class="day-panel">
            <div class="day-details" aria-live="polite"><p class="eyebrow">YOUR DAY, YOUR PACE</p><div class="selected-number" id="selected-day"><?= sprintf('%02d', $selectedDay) ?></div><h3 id="selected-label"><?= $month ?> 月 <?= $selectedDay ?> 日，星期<?= $weekdays[(int) $selectedDate->format('w')] ?></h3><p class="day-caption">讓平凡的一天，也有自己的光。</p></div>
            <div class="daily-note"><span class="note-symbol" aria-hidden="true">✳</span><p>日子不必填滿，<br>留白也是一種安排。</p><span class="note-caption">A MOMENT TO YOURSELF</span></div>
            <div class="month-stats"><div><strong><?= $daysInMonth ?></strong><span>本月天數</span></div><div><strong><?= $weekendCount ?></strong><span>週末天數</span></div></div>
        </aside>
    </section>
    <section class="jump-bar"><div><span class="jump-symbol" aria-hidden="true">↗</span><div><h3>下一站，哪個月？</h3><p>過去與未來，都能自在翻閱。</p></div></div><form method="get" action="index.php"><label for="year">年份</label><input id="year" type="number" name="year" min="1" max="9999" required value="<?= $year ?>"><label for="month">月份</label><select id="month" name="month"><?php for ($m = 1; $m <= 12; $m++): ?><option value="<?= $m ?>" <?= $m === $month ? 'selected' : '' ?>><?= $m ?> 月</option><?php endfor; ?></select><button class="jump-button" type="submit">前往 <span aria-hidden="true">→</span></button></form></section>
</main>
<footer><span>日序 DAYFORM <b>© <?= date('Y') ?></b></span><span>把時間，留給重要的事。 <span aria-hidden="true">✳</span></span><span>PHP 萬年曆 / 時間編輯誌</span></footer>
<script>
const days = document.querySelectorAll('.date-cell');
days.forEach(button => button.addEventListener('click', () => {
    days.forEach(day => day.setAttribute('aria-pressed', 'false'));
    button.setAttribute('aria-pressed', 'true');
    document.getElementById('selected-day').textContent = button.dataset.day.padStart(2, '0');
    document.getElementById('selected-label').textContent = '<?= $month ?> 月 ' + button.dataset.day + ' 日，星期' + button.dataset.weekday;
}));
</script>
<script src="calendar-editorial-motion.js?v=<?= filemtime(__DIR__ . '/calendar-editorial-motion.js') ?>"></script>
</body>
</html>