<?php // Hər gün bir dəfə işləyir: vaxtı çatan xatırlatmaları göndərir.
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/lib.php';
$today = date('Y-m-d'); $n = $fail = 0;
foreach (q('SELECT * FROM cars WHERE chat_id IS NOT NULL OR id IN (SELECT car_id FROM push)')->fetchAll() as $c) {
  $new = array_filter(due($c, $today), fn($d) => !q('SELECT 1 FROM sent WHERE car_id=? AND kind=? AND due=? AND step=?', [$c['id'], $d[0], $d[1], $d[2]])->fetchColumn());
  if (!$new) continue;
  $msg = implode("\n", array_column($new, 3));
  q('UPDATE cars SET last_msg=? WHERE id=?', [$msg, $c['id']]);
  $ok = $c['chat_id'] && (tg('sendMessage', ['chat_id' => $c['chat_id'], 'text' => "$msg\n\n" . cfg('url') . '/masinim'])['ok'] ?? false);
  $ok = push_send((int)$c['id']) || $ok;
  if (!$ok) { $fail++; continue; }
  foreach ($new as $d) q('INSERT IGNORE INTO sent (car_id,kind,due,step) VALUES (?,?,?,?)', [$c['id'], $d[0], $d[1], $d[2]]);
  $n++;
}
q('DELETE FROM limits WHERE day<?', [$today]);
echo "$today: göndərildi $n, alınmadı $fail\n";
