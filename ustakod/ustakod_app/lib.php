<?php
declare(strict_types=1);
mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Baku');
const APP = __DIR__;
const MAIN_CODES = 108; // codes.txt-dəki ən çox rast gəlinən kodlar, axtarışda öndədir

function cfg(string $k) { static $c; $c ??= require (getenv('USTAKOD_CONFIG') ?: APP . '/config.php'); return $c[$k] ?? null; }
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function db(): PDO {
  static $p; if ($p) return $p;
  return $p = new PDO(cfg('dsn'), cfg('db_user') ?: null, cfg('db_pass') ?: null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
}
function q(string $sql, array $a = []): PDOStatement {
  if (str_starts_with(cfg('dsn'), 'sqlite')) $sql = str_replace('INSERT IGNORE', 'INSERT OR IGNORE', $sql);
  $s = db()->prepare($sql); $s->execute($a); return $s;
}
function install(): void {
  $id = str_starts_with(cfg('dsn'), 'sqlite') ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
  foreach ([
    "cars (id $id, token CHAR(64) NOT NULL UNIQUE, make VARCHAR(40), model VARCHAR(40), year INT, km INT, km_at DATE, monthly INT, oil_km INT, oil_int INT, ins DATE NULL, insp DATE NULL, chat_id VARCHAR(24) NULL, tg_code CHAR(16) UNIQUE, last_msg VARCHAR(500) NULL, created DATETIME)",
    "push (hash CHAR(64) PRIMARY KEY, car_id INT NOT NULL, endpoint VARCHAR(1000) NOT NULL)",
    "sent (car_id INT, kind VARCHAR(8), due VARCHAR(12), step INT, PRIMARY KEY (car_id, kind, due, step))",
    "votes (page VARCHAR(60), voter CHAR(32), yes INT, day DATE, PRIMARY KEY (page, voter))",
    "reports (id $id, page VARCHAR(80), msg VARCHAR(1000), contact VARCHAR(80), created DATETIME)",
    "visits (day DATE, visitor CHAR(32), PRIMARY KEY (day, visitor))",
    "misses (term VARCHAR(60) PRIMARY KEY, n INT)",
    "limits (day DATE, who CHAR(32), n INT, PRIMARY KEY (day, who))",
    "cams (id $id, lat INT NOT NULL, lon INT NOT NULL, dir INT NOT NULL, day DATE NOT NULL)",
    "cam_votes (id $id, cam_id INT NOT NULL, voter CHAR(64) NOT NULL, yes INT NOT NULL, lim INT NULL, day DATE NOT NULL, UNIQUE (cam_id, voter))",
    "reminders (id $id, car_id INT NOT NULL, kind VARCHAR(8) NOT NULL, title VARCHAR(60) NOT NULL, due DATE NULL, km INT NULL, every_mo INT NULL, every_km INT NULL)",
    "expenses (id $id, car_id INT NOT NULL, day DATE NOT NULL, kind VARCHAR(8) NOT NULL, qepik INT NOT NULL, cl INT NULL, km INT NULL, full INT NOT NULL, note VARCHAR(80) NOT NULL)",
    "cache (k CHAR(40) PRIMARY KEY, v TEXT, day DATE)",
    "settings (k VARCHAR(40) PRIMARY KEY, v TEXT)",
  ] as $t) {
    db()->exec("CREATE TABLE IF NOT EXISTS $t"); if (db()->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') continue;
    // Hostinqin standart latin1 kodlaşdırması ə, ı, ş hərflərini "?" edir
    $n = strtok($t, ' '); $c = q('SELECT TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?', [$n])->fetchColumn();
    if ($c !== 'utf8mb4_bin') { db()->exec("ALTER TABLE $n CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_bin"); if ($n === 'cache') q('DELETE FROM cache'); }
  }
  // owner: ikinci və sonrakı maşınlar birinciyə bağlıdır; token, Telegram, push və şəhər birincidədir
  foreach (['owner' => 'INT NULL', 'city' => 'VARCHAR(20) NULL', 'pub' => 'CHAR(16) NULL'] as $k => $t) try { q("SELECT $k FROM cars LIMIT 1"); } catch (PDOException) { db()->exec("ALTER TABLE cars ADD COLUMN $k $t"); }
  // osm: OpenStreetMap-dəki nömrə, sürücünün qeydində boşdur; lim: OpenStreetMap-dəki hədd
  foreach (['osm' => 'BIGINT NULL', 'lim' => 'INT NULL'] as $k => $t) try { q("SELECT $k FROM cams LIMIT 1"); } catch (PDOException) { db()->exec("ALTER TABLE cams ADD COLUMN $k $t"); }
  $x = 'ƏəIıİiŞşĞğÖöÜüÇç'; setting('herf', $x);
  if (q('SELECT v FROM settings WHERE k=?', ['herf'])->fetchColumn() !== $x) throw new RuntimeException('Baza Azərbaycan hərflərini saxlamır');
}
function setting(string $k, ?string $v = null): ?string {
  if ($v !== null) { q('DELETE FROM settings WHERE k=?', [$k]); q('INSERT INTO settings (k,v) VALUES (?,?)', [$k, $v]); return $v; }
  $r = q('SELECT v FROM settings WHERE k=?', [$k])->fetchColumn(); return $r === false ? null : $r;
}

/* ---------- Məzmun ---------- */
function rows(string $f): array { return array_filter(file(APP . "/$f", FILE_IGNORE_NEW_LINES), fn($l) => $l !== '' && $l[0] !== '#'); }
function codes(): array {
  static $o; if ($o) return $o; $m = []; $o = [];
  foreach (array_merge(rows('codes.txt'), rows('codes-extra.txt')) as $i => $l) {
    if ($l[0] === '@') { [$k, $v] = explode(' = ', $l, 2); $m[$k] = $v; continue; }
    [$c, $lv, $t, $d, $why, $do, $tip] = explode('|', $l);
    $o[$c] = ['id' => $c, 'level' => $lv, 'title' => $t, 'text' => $d, 'why' => explode(';', $m[$why] ?? $why), 'do' => explode(';', $m[$do] ?? $do), 'tip' => "$c kodu çıxır. $tip", 'url' => "/kod/$c", 'keys' => '', 'extra' => count($o) >= MAIN_CODES];
  }
  ksort($o, SORT_STRING); return $o;
}
function brands(): array { // [slug => ['name','note','codes'=>[kod=>…]]]
  static $o; if ($o) return $o; $o = []; $b = '';
  foreach (file(APP . '/brands.txt', FILE_IGNORE_NEW_LINES) as $l) {
    if (str_starts_with($l, '## ')) { [$b, $n, $t] = explode('|', substr($l, 3)); $o[$b] = ['name' => $n, 'note' => $t, 'codes' => []]; continue; }
    if ($l === '' || $l[0] === '#') continue;
    [$c, $lv, $t, $d, $why, $do, $tip] = explode('|', $l); $n = $o[$b]['name'];
    $o[$b]['codes'][$c] = ['id' => $c, 'level' => $lv, 'title' => $t, 'text' => $d, 'why' => explode(';', $why), 'do' => explode(';', $do), 'tip' => "$c kodu çıxır ($n). $tip", 'url' => "/marka/$b/$c", 'keys' => $n, 'brand' => $b, 'extra' => true];
  }
  return $o;
}
function notes(string $c): array { $r = []; foreach (rows('notes.txt') as $l) { [$k, $b, $t] = explode('|', $l); if ($k === $c) $r[$b] = $t; } return $r; }
function brand_codes(?string $c = null): array { $r = []; foreach (brands() as $b) foreach ($b['codes'] as $k => $x) if ($c === null || $c === $k) $r[] = $x; return $r; }
function all_pages(): array { return array_merge(codes(), lamps(), symptoms(), brand_codes()); }
function lamps(): array {
  static $o; if ($o) return $o; $o = [];
  foreach (rows('lamps.txt') as $l) { [$s, $col, $lv, $t, $d, $do, $tip, $ic] = explode('|', $l);
    $o[$s] = ['id' => $s, 'color' => $col, 'level' => $lv, 'title' => $t, 'text' => $d, 'why' => [], 'do' => explode(';', $do), 'tip' => $tip, 'icon' => $ic, 'url' => "/lampa/$s", 'keys' => 'lampa işarə']; }
  return $o;
}
function symptoms(): array {
  static $o; if ($o) return $o; $o = [];
  $g = ''; foreach (file(APP . '/symptoms.txt', FILE_IGNORE_NEW_LINES) as $l) { if (str_starts_with($l, '## ')) $g = substr($l, 3); if ($l === '' || $l[0] === '#') continue; [$s, $lv, $t, $d, $why, $do, $tip, $rel, $keys] = explode('|', $l);
    $o[$s] = ['id' => $s, 'level' => $lv, 'title' => $t, 'text' => $d, 'why' => explode(';', $why), 'do' => explode(';', $do), 'tip' => $tip, 'rel' => explode(',', $rel), 'url' => "/elamet/$s", 'keys' => $keys, 'group' => $g]; }
  return $o;
}
function plain(string $s): string {
  return strtolower(strtr($s, ['ə'=>'e','Ə'=>'e','ı'=>'i','I'=>'i','İ'=>'i','ö'=>'o','Ö'=>'o','ü'=>'u','Ü'=>'u','ğ'=>'g','Ğ'=>'g','ş'=>'s','Ş'=>'s','ç'=>'c','Ç'=>'c']));
}
function code_in(string $s): ?string {
  if (preg_match('/^\s*([0-3][0-9a-f]{3})\s*$/i', $s, $m)) return 'P' . strtoupper($m[1]);
  return preg_match('/(?<![a-z0-9])([pbcu])\s*-?([0-3][0-9a-f]{3})(?![0-9a-z])/i', $s, $m) ? strtoupper($m[1] . $m[2]) : null;
}
function search(string $s): array {
  $stop = ['masin','masinim','masinin','avtomobil','bir','ve','var','olur','niye','nece','cox','menim'];
  $words = array_filter(preg_split('/[^a-z0-9]+/', plain($s)), fn($w) => strlen($w) > 2 && !in_array($w, $stop, true));
  $hits = [];
  foreach ([[symptoms(), 2], [lamps(), 1], [codes(), 0], [brand_codes(), 0]] as [$set, $bonus]) foreach ($set as $x) {
    $a = ' ' . plain($x['title'] . ' ' . $x['keys']); $b = ' ' . plain($x['text'] . ' ' . implode(' ', $x['why'])); $n = 0;
    foreach ($words as $w) { $w = ' ' . substr($w, 0, 5); $n += str_contains($a, $w) ? 6 : (str_contains($b, $w) ? 2 : 0); }
    // adında olan söz açar sözdən, qısa (ümumi) ad uzun addan öndədir
    if ($n) { $t = ' ' . plain($x['title']); foreach ($words as $w) if (str_contains($t, ' ' . substr($w, 0, 5))) $n += 1; $n -= min(9, substr_count($t, ' ')) / 10; }
    if ($n) $hits[] = [$n + $bonus - (($x['extra'] ?? false) ? 1 : 0), $x];
  }
  usort($hits, fn($p, $r) => $r[0] <=> $p[0]);
  return array_column(array_slice($hits, 0, 12), 1);
}

/* ---------- Ziyarətçi, limit, maşın ---------- */
function who(string $extra = ''): string { return substr(hash_hmac('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . $extra, (string)cfg('salt')), 0, 32); }
function allow(int $max = 60, string $what = ''): bool { // $what: ayrıca sayğac
  $a = [date('Y-m-d'), who($what)];
  q('INSERT IGNORE INTO limits (day,who,n) VALUES (?,?,0)', $a); q('UPDATE limits SET n=n+1 WHERE day=? AND who=?', $a);
  return (int)q('SELECT n FROM limits WHERE day=? AND who=?', $a)->fetchColumn() <= $max;
}
function me(): ?array { // cookie sahibinin əsas qeydi
  $t = $_COOKIE['masin'] ?? ''; if (!is_string($t) || !preg_match('/^[0-9a-f]{48}$/', $t)) return null;
  return q('SELECT * FROM cars WHERE token=?', [hash('sha256', $t)])->fetch() ?: null;
}
function cars(array $me): array { return q('SELECT * FROM cars WHERE id=? OR owner=? ORDER BY id', [$me['id'], $me['id']])->fetchAll(); }
function car(): ?array { // seçilmiş maşın
  if (!($me = me())) return null; $s = $_COOKIE['secim'] ?? ''; if (!is_string($s) || !ctype_digit($s) || strlen($s) > 9) return $me;
  return q('SELECT * FROM cars WHERE id=? AND (id=? OR owner=?)', [(int)$s, $me['id'], $me['id']])->fetch() ?: $me;
}
function days_to(?string $d, string $today): ?int { return $d ? (int)round((strtotime("$d 12:00 UTC") - strtotime("$today 12:00 UTC")) / 86400) : null; }
function km_now(array $c, string $today): int { return (int)$c['km'] + (int)round(max(0, days_to($today, (string)$c['km_at'])) * (int)$c['monthly'] / 30); }
function num(int $n): string { return number_format($n, 0, '', ' '); }

/** Bu gün göndərilməli xatırlatmalar: [növ, son hədd, pillə, mətn] */
function due(array $c, string $today): array {
  $out = []; $name = trim($c['make'] . ' ' . $c['model']);
  foreach (['ins' => 'Sığortanın', 'insp' => 'Texniki baxışın'] as $k => $t) {
    $left = days_to($c[$k], $today); if ($left === null || $left < 0 || $left > 30) continue;
    foreach ([0, 1, 7, 30] as $step) if ($left <= $step) break;
    $out[] = [$k, $c[$k], $step, "$name: $t " . ($left ? "vaxtına $left gün qalıb" : 'vaxtı bu gün bitir') . ' (' . date('d.m.Y', strtotime($c[$k])) . ').'];
  }
  if ($c['oil_int']) {
    $at = $c['oil_km'] + $c['oil_int']; $left = $at - km_now($c, $today);
    if ($left <= 500) $out[] = ['oil', (string)$at, $left > 0 ? 500 : 0, $left > 0 ? "$name: yağ dəyişməyə təxminən " . num($left) . ' km qalıb.' : "$name: yağ dəyişmə vaxtı çatıb (" . num($at) . ' km).'];
  }
  return $out;
}

/* ---------- Telegram ---------- */
function http_post(string $url, string $body, array $head): array {
  $c = curl_init($url);
  curl_setopt_array($c, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_HTTPHEADER => $head, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS]);
  $r = curl_exec($c); return [(int)curl_getinfo($c, CURLINFO_RESPONSE_CODE), (string)$r];
}
function tg_token(): string { static $f; return (string)(cfg('telegram_token') ?: ($f ??= trim((string)@file_get_contents(APP . '/TOKEN.txt')))); }
/** Tokeni yoxlayır, webhook-u qurur, botun adını yadda saxlayır. Uğurda null, yoxsa səhv mətni qaytarır. */
function tg_connect(string $token): ?string {
  if (!preg_match('/^\d{6,}:[A-Za-z0-9_-]{30,}$/', $token)) return 'Token düzgün görünmür. @BotFather-in verdiyi sətri tam kopyala.';
  $me = tg('getMe', [], $token); if (!($me['ok'] ?? false)) return 'Telegram bu tokeni qəbul etmədi.';
  $w = tg('setWebhook', ['url' => cfg('url') . '/api/telegram', 'secret_token' => cfg('telegram_secret'), 'allowed_updates' => ['message']], $token);
  if (!($w['ok'] ?? false)) return 'Bot tapıldı, amma sayta qoşulmadı. Bir azdan yenidən yoxla.';
  setting('bot', $me['result']['username']); return null;
}
function tg(string $method, array $p = [], string $token = ''): ?array {
  $token = $token ?: tg_token(); if ($token === '') return null;
  [, $r] = http_post("https://api.telegram.org/bot$token/$method", json_encode($p ?: new stdClass), ['Content-Type: application/json']);
  return json_decode($r, true);
}
function tg_update(array $u): void {
  $m = $u['message'] ?? null; if (!$m || ($m['chat']['type'] ?? '') !== 'private') return;
  $chat = (string)$m['chat']['id']; $text = trim((string)($m['text'] ?? ''));
  $say = fn($t) => tg('sendMessage', ['chat_id' => $chat, 'text' => $t]);
  if (preg_match('~^/start ([0-9a-f]{16})$~', $text, $x)) {
    $c = q('SELECT * FROM cars WHERE tg_code=?', [$x[1]])->fetch();
    if (!$c) { $say('Bu link artıq istifadə olunub. Saytda "Telegram-a qoş" düyməsini yenidən bas: ' . cfg('url') . '/masinim'); return; }
    q('UPDATE cars SET chat_id=?, tg_code=? WHERE id=?', [$chat, bin2hex(random_bytes(8)), $c['id']]);
    $say("Hazırdır! {$c['make']} {$c['model']} üçün xatırlatmalar bura gələcək. Hava xəbərdarlığı üçün saytda şəhərini seç.\n\nDayandırmaq üçün: /stop");
  } elseif ($text === '/stop') { q('UPDATE cars SET chat_id=NULL WHERE chat_id=?', [$chat]); $say('Xatırlatmalar dayandırıldı.'); }
  else $say('Xatırlatma qurmaq üçün: ' . cfg('url') . '/masinim');
}

/* ---------- Brauzer bildirişi (məzmunsuz Web Push, mətni service worker saytdan alır) ---------- */
function b64u(string $s): string { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
function vapid(): array {
  $pem = setting('vapid');
  if (!$pem) { openssl_pkey_export(openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]), $pem); setting('vapid', $pem); }
  $ec = openssl_pkey_get_details(openssl_pkey_get_private($pem))['ec'];
  return [$pem, b64u("\x04" . str_pad($ec['x'], 32, "\0", STR_PAD_LEFT) . str_pad($ec['y'], 32, "\0", STR_PAD_LEFT))];
}
function vapid_jwt(string $aud, string $pem): string {
  $in = b64u('{"typ":"JWT","alg":"ES256"}') . '.' . b64u(json_encode(['aud' => $aud, 'exp' => time() + 43200, 'sub' => cfg('url')], JSON_UNESCAPED_SLASHES));
  openssl_sign($in, $der, $pem, OPENSSL_ALGO_SHA256);
  $o = 2; $raw = ''; for ($i = 0; $i < 2; $i++) { $n = ord($der[$o + 1]); $raw .= str_pad(ltrim(substr($der, $o + 2, $n), "\0"), 32, "\0", STR_PAD_LEFT); $o += 2 + $n; }
  return $in . '.' . b64u($raw);
}
function push_ok(string $u): bool {
  $p = parse_url($u); $h = $p['host'] ?? '';
  return ($p['scheme'] ?? '') === 'https' && !isset($p["port"]) && !isset($p["user"]) && strlen($u) < 1000 && preg_match('/^(fcm\.googleapis\.com|updates\.push\.services\.mozilla\.com|[a-z0-9-]+\.push\.apple\.com|[a-z0-9.-]+\.notify\.windows\.com)$/', $h);
}
function push_send(int $car): bool {
  $ok = false; [$pem, $pub] = vapid();
  foreach (q('SELECT * FROM push WHERE car_id=?', [$car])->fetchAll() as $s) {
    [$st] = http_post($s['endpoint'], '', ['TTL: 86400', 'Content-Length: 0', 'Authorization: vapid t=' . vapid_jwt('https://' . parse_url($s['endpoint'], PHP_URL_HOST), $pem) . ", k=$pub"]);
    if ($st >= 200 && $st < 300) $ok = true; elseif ($st === 404 || $st === 410) q('DELETE FROM push WHERE hash=?', [$s['hash']]);
  }
  return $ok;
}
