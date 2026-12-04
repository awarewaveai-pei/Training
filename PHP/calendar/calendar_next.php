<?php
declare(strict_types=1);

$year = isset($_GET['year']) && is_string($_GET['year']) ? filter_var($_GET['year'], FILTER_VALIDATE_INT) : false;
$month = isset($_GET['month']) && is_string($_GET['month']) ? filter_var($_GET['month'], FILTER_VALIDATE_INT) : false;

if ($year === false || $year < 1 || $year > 9999 || $month === false || $month < 1 || $month > 12) {
    $year = (int) date('Y');
    $month = (int) date('n');
}

if ($month === 12 && $year < 9999) {
    $year++;
    $month = 1;
} elseif ($month < 12) {
    $month++;
}

header('Location: index.php?year=' . $year . '&month=' . $month);
exit;
