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
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#090c10"><title>ORBIT / 時間航行介面</title><link rel="stylesheet" href="calendar-orbit.css?v=<?= filemtime(__DIR__ . '/calendar-orbit.css') ?>"></head>
<body>
<div class="ambient" aria-hidden="true"></div>
<header class="masthead"><a href="calendar-classic.php" class="wordmark"><span class="brand-glyph" aria-hidden="true">◈</span> ORBIT<span class="edition">CHRONOS / 02</span></a><nav aria-label="切換設計版本"><a aria-current="page" href="calendar-classic.php?year=<?= $year ?>&amp;month=<?= $month ?>">星際控制台</a><a href="index.php?year=<?= $year ?>&amp;month=<?= $month ?>">時間編輯誌 ↗</a></nav><a class="exit" href="index.php">萬年曆首頁 ↗</a></header>
<main class="console">
<aside class="navigation"><div class="rail-title"><span class="signal"></span> 時間導航 <small>01—12</small></div><form action="calendar-classic.php" method="get" class="year-form"><label for="year">航行年份 / YEAR</label><div><input id="year" type="number" name="year" min="1" max="9999" required value="<?= $year ?>"><input type="hidden" name="month" value="<?= $month ?>"><button aria-label="前往年份" type="submit">↗</button></div></form><nav class="month-list" aria-label="選擇月份"><?php foreach ($monthNames as $i => $name): ?><a href="calendar-classic.php?year=<?= $year ?>&amp;month=<?= $i + 1 ?>" <?= $month === $i + 1 ? 'aria-current="date"' : '' ?>><span><?= sprintf('%02d', $i + 1) ?></span><b><?= strtoupper(substr($name,0,3)) ?></b><i aria-hidden="true">↗</i></a><?php endforeach; ?></nav><a class="now-link" href="calendar-classic.php"><span>◎</span> 返回今天 <span>↗</span></a><div class="rail-foot">GREGORIAN SYSTEM<br>0001 — 9999</div></aside>
<section class="calendar-deck" aria-label="月曆"><header class="deck-heading"><div><p class="micro">TEMPORAL NAVIGATION / <?= sprintf('%04d.%02d', $year, $month) ?></p><h1><?= strtoupper($monthNames[$month-1]) ?><span> / <?= sprintf('%02d', $month) ?></span></h1></div><div class="paging"><?php if ($year===1 && $month===1): ?><span aria-disabled="true">←</span><?php else: ?><a aria-label="上個月" href="calendar-classic.php?year=<?= $month===1 ? $year-1 : $year ?>&amp;month=<?= $month===1 ? 12 : $month-1 ?>">←</a><?php endif; ?><?php if ($year===9999 && $month===12): ?><span aria-disabled="true">→</span><?php else: ?><a aria-label="下個月" href="calendar-classic.php?year=<?= $month===12 ? $year+1 : $year ?>&amp;month=<?= $month===12 ? 1 : $month+1 ?>">→</a><?php endif; ?></div></header>
<div class="matrix-heading"><span><i class="signal"></i> MONTH MATRIX</span><span><?= sprintf('%04d', $year) ?> 年 <?= $month ?> 月</span></div>
<div class="weekdays"><?php foreach ($weekdays as $i=>$name): ?><div><?= ['SUN','MON','TUE','WED','THU','FRI','SAT'][$i] ?><span><?= $name ?></span></div><?php endforeach; ?></div>
<div class="matrix" style="--rows:<?= (int) ceil(($offset+$daysInMonth)/7) ?>">
<?php for ($b=0;$b<$offset;$b++): ?><div class="void" aria-hidden="true"><span>·</span></div><?php endfor; ?>
<?php for($day=1;$day<=$daysInMonth;$day++): ?>
<?php $date=sprintf('%04d-%02d-%02d',$year,$month,$day);$w=($offset+$day-1)%7;$dayOfYear=(int)$firstDay->setDate($year,$month,$day)->format('z')+1; ?>
<button type="button" class="date-cell <?= $w%6===0 ? 'weekend' : '' ?> <?= $date===$today ? 'is-today' : '' ?>" data-day="<?= $day ?>" data-weekday="<?= $weekdays[$w] ?>" data-ordinal="<?= $dayOfYear ?>" aria-pressed="<?= $day===$selectedDay ? 'true' : 'false' ?>" aria-label="<?= $year ?>年<?= $month ?>月<?= $day ?>日 星期<?= $weekdays[$w] ?><?= $date===$today ? '，今天' : '' ?>" <?= $date===$today ? 'aria-current="date"' : '' ?>><span class="cell-index"><?= sprintf('%02d',$day) ?></span><span class="cell-mark" aria-hidden="true">+</span><span class="cell-label"><?= $date===$today ? '● TODAY' : ($w%6===0 ? 'WEEKEND' : '') ?></span></button>
<?php endfor; ?>
<?php for($b=($offset+$daysInMonth)%7;$b>0&&$b<7;$b++): ?><div class="void" aria-hidden="true"><span>·</span></div><?php endfor; ?>
</div><div class="deck-footer"><span><i></i> 今天 <i></i> 已選日期</span><span>選取日期，查看時間座標 ↗</span></div></section>
<aside class="telemetry"><div class="rail-title">日期觀測 <small>LIVE VIEW</small></div><div class="radar" aria-hidden="true"><div class="radar-ring"></div><div class="radar-axis"></div><div class="radar-sweep"></div><span class="radar-dot"></span><span class="radar-center">✧</span><span class="radar-label">TEMPORAL FIELD</span></div><div class="coordinate" aria-live="polite"><p class="micro">LOCKED COORDINATE</p><div class="coordinate-date"><span><?= sprintf('%02d',$month) ?></span><b>/</b><strong id="selected-day"><?= sprintf('%02d',$selectedDay) ?></strong></div><h2 id="selected-label"><?= $year ?> 年 <?= $month ?> 月 <?= $selectedDay ?> 日 · 星期<?= $weekdays[(int)$selectedDate->format('w')] ?></h2><dl><div><dt>年度第幾天</dt><dd id="ordinal"><?= sprintf('%03d',(int)$selectedDate->format('z')+1) ?></dd></div><div><dt>本月進度</dt><dd id="progress-text"><?= (int)round($selectedDay/$daysInMonth*100) ?>%</dd></div></dl><div class="progress"><span id="progress" style="width:<?= $selectedDay/$daysInMonth*100 ?>%"></span></div></div><div class="month-data"><div><span>本月天數</span><strong><?= $daysInMonth ?></strong></div><div><span>週末天數</span><strong><?= $weekendCount ?></strong></div></div><p class="observation-note">時間持續前行。<br><span>你決定下一個座標。</span></p></aside>
</main>
<footer class="statusbar"><span><i class="signal"></i> ORBIT / 時間航行介面</span><span>CALENDAR ENGINE · PHP</span><time id="clock">—</time></footer>
<script>
const cells = [...document.querySelectorAll('.date-cell')];
const total = <?= $daysInMonth ?>;
function selectDay(button) {
    window.orbitMotion?.lock(button);
    cells.forEach(cell => cell.setAttribute('aria-pressed', String(cell === button)));
    document.getElementById('selected-day').textContent = button.dataset.day.padStart(2,'0');
    document.getElementById('selected-label').textContent = '<?= $year ?> 年 <?= $month ?> 月 ' + button.dataset.day + ' 日 · 星期' + button.dataset.weekday;
    document.getElementById('ordinal').textContent = button.dataset.ordinal.padStart(3,'0');
    const percent = Number(button.dataset.day) / total * 100;
    document.getElementById('progress-text').textContent = Math.round(percent) + '%';
    document.getElementById('progress').style.width = percent + '%';
}
cells.forEach((button,index) => {
    button.addEventListener('click', () => selectDay(button));
    button.addEventListener('keydown',event => {
        const delta = {ArrowLeft:-1,ArrowRight:1,ArrowUp:-7,ArrowDown:7}[event.key];
        if (delta === undefined) return;
        event.preventDefault();
        const next = cells[Math.max(0,Math.min(cells.length-1,index+delta))];
        selectDay(next);next.focus();
    });
});
const clock = document.getElementById('clock');
function tick(){const now=new Date();clock.textContent=new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Taipei',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false}).format(now)+' / TAIPEI';clock.dateTime=now.toISOString();}
tick();setInterval(tick,1000);
</script><script src="calendar-orbit-motion.js?v=<?= filemtime(__DIR__ . '/calendar-orbit-motion.js') ?>"></script></body></html>