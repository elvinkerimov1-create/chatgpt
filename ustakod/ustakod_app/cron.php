<?php // php cron.php: gündəlik xatırlatmalar; php cron.php hava: axşam, sabahın hava xəbərdarlığı
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/lib.php'; require __DIR__ . '/care.php'; require __DIR__ . '/drive.php';
$today = date('Y-m-d');
if (($argv[1] ?? '') === 'hava') { [$n, $fail] = run_weather(); echo "$today hava: göndərildi $n, alınmadı $fail\n"; exit; }
if (($argv[1] ?? '') === 'kamera') { echo "$today kamera: " . osm_run() . "\n"; exit; } // ayda bir, OpenStreetMap
[$n, $fail] = run_reminders($today);
q('DELETE FROM limits WHERE day<?', [$today]);
echo "$today: göndərildi $n, alınmadı $fail\n";
