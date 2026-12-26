<?php
declare(strict_types=1);
const PUB = __DIR__;
$f = __DIR__ . strtok($_SERVER['REQUEST_URI'], '?');
if (PHP_SAPI === 'cli-server' && is_file($f)) return false;
$app = dirname(__DIR__) . '/ustakod_app'; require "$app/lib.php"; require "$app/vin.php"; require "$app/views.php"; require "$app/tools.php"; require "$app/care.php"; require "$app/drive.php";
ini_set('display_errors', '0');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin');
set_exception_handler(function ($e) { error_log('ustakod: ' . $e->getMessage()); if (!headers_sent()) http_response_code(500); echo '<!DOCTYPE html><meta charset="utf-8"><p>Xəta baş verdi. Bir azdan yenidən yoxla.</p>'; });
$p = '/' . trim(rawurldecode(strtok($_SERVER['REQUEST_URI'], '?')), '/'); $post = $_SERVER['REQUEST_METHOD'] === 'POST';
$s = fn($k, $n = 1000) => is_string($_POST[$k] ?? null) ? mb_substr(trim(mb_scrub($_POST[$k])), 0, $n) : '';
function out($d, int $st = 200): never { http_response_code($st); header('Content-Type: application/json'); header('Cache-Control: no-store'); exit(json_encode($d, JSON_UNESCAPED_UNICODE)); }
function go(string $u): never { header("Location: $u", true, 303); exit; }
$secure = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTPS'] ?? '') === '1' || ($_SERVER['SERVER_PORT'] ?? '') === '443';
$cookie = fn($v, $t) => setcookie('masin', $v, ['expires' => $t, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
$pick = fn($v, $t = null) => setcookie('secim', $v, ['expires' => $t ?? time() + 86400 * 390, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);

if (!$secure && !$post && str_starts_with(cfg('url'), 'https:')) { header('Location: ' . cfg('url') . $_SERVER['REQUEST_URI'], true, 301); exit; }
if ($secure) header('Strict-Transport-Security: max-age=2592000');
if ($post && $p === '/api/telegram') {
  if (!cfg('telegram_secret') || !hash_equals((string)cfg('telegram_secret'), $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '')) out([], 403);
  tg_update(json_decode((string)file_get_contents('php://input'), true) ?: []); out(['ok' => true]);
}
$setup = preg_match('~^/qosul/([0-9a-f]{40})$~', $p, $m) && hash_equals((string)setting('setup_key'), hash('sha256', $m[1]));
if ($setup) { header('Cache-Control: no-store'); header('Referrer-Policy: same-origin'); if (!$secure) { v_msg(403, 'HTTPS gözlənilir', 'Tokenin təhlükəsizliyi üçün bu səhifə yalnız https:// ilə açılır.'); exit; } }
if ($post) {
  $o = $_SERVER['HTTP_ORIGIN'] ?? ''; if ($o !== '' && parse_url($o, PHP_URL_HOST) !== strtok($_SERVER['HTTP_HOST'], ':')) out(['error' => 'origin'], 403);
  if (!($p === '/api/yol' || $p === '/api/yer' ? allow(150, 'yol') : allow())) { if (str_starts_with($p, '/api/')) out(['error' => 'limit'], 429); v_msg(429, 'Çox sorğu', 'Bu gün üçün limit dolub, sabah yenidən yoxla.'); exit; }
  $page = $s('page', 60);
  if ($setup) {
    $t = $s('token', 100); if ($e = tg_connect($t)) { http_response_code(422); v_connect($e); exit; }
    umask(077); if (file_put_contents(APP . '/TOKEN.txt', $t) === false) { setting('bot', ''); v_connect('Token yadda saxlanmadı, yenidən yoxla.'); exit; }
    q('DELETE FROM settings WHERE k=?', ['setup_key']); v_msg(200, 'Bot qoşuldu', 'Hazırdır: @' . setting('bot')); exit;
  }
  switch ($p) {
    case '/api/ses':
      if (!in_array($page, array_column(all_pages(), 'url'), true)) out([], 400);
      q('DELETE FROM votes WHERE page=? AND voter=?', [$page, who()]); q('INSERT INTO votes (page,voter,yes,day) VALUES (?,?,?,?)', [$page, who(), (int)($s('v') === '1'), date('Y-m-d')]); out(['ok' => true]);
    case '/api/bildiris':
      $c = me(); $e = $s('endpoint', 1001); if (!$c || !push_ok($e)) out(['error' => 'uyğun deyil'], 400);
      q('DELETE FROM push WHERE hash=?', [hash('sha256', $e)]); q('INSERT INTO push (hash,car_id,endpoint) VALUES (?,?,?)', [hash('sha256', $e), $c['id'], $e]);
      q('UPDATE cars SET last_msg=? WHERE id=?', ['Bildirişlər açıqdır. Vaxt yaxınlaşanda buradan xəbər verəcəyik.', $c['id']]); out(['ok' => push_send((int)$c['id'])]);
    case '/api/yol': $r = route($s('a', 24), $s('b', 24)); is_array($r) ? out($r) : out(['error' => $r], $r === 'yer' ? 400 : ($r === 'yox' ? 404 : 503));
    case '/api/yer': $r = places($s('q', 80)); $r === null ? out(['error' => 'xidmət'], 503) : out($r);
    case '/api/kamera': $u = cam_me(true, $secure); $id = (int)$s('id', 9);
      if (!$id) ($id = cam_add($s('la', 12), $s('lo', 12), $s('dir', 6), $u)) ? out(['id' => $id]) : out(['error' => 'yer'], 400);
      if (!q('SELECT 1 FROM cams WHERE id=?', [$id])->fetchColumn()) out(['error' => 'yoxdur'], 404);
      if ($s('yox') === '1') { cam_vote($id, $u, 0); out(['ok' => true]); } cam_lim($id, $u, (int)$s('lim', 3)) ? out(['ok' => true]) : out(['error' => 'hədd'], 400);
    case '/vin': header('Cache-Control: no-store'); v_vin($s('vin', 60)); exit;
    case '/analiz': analyze_post(); exit;
    case '/almadan': buy_post(); exit;
    case '/xerc': header('Cache-Control: no-store'); if ($c = car()) cost_post($c); else go('/xerc'); exit;
    case '/xerc/sil': if ($c = car()) q('DELETE FROM expenses WHERE id=? AND car_id=?', [(int)$s('id', 12), $c['id']]); go('/xerc');
    case '/haqqinda':
      if ($s('website') === '' && $s('msg') !== '') q('INSERT INTO reports (page,msg,contact,created) VALUES (?,?,?,?)', [$s('page', 80), $s('msg'), $s('contact', 80), date('Y-m-d H:i:s')]); go('/haqqinda?ok=1#sehv');
    case '/xatirlat': case '/xatirlat/edildi': case '/xatirlat/sil': header('Cache-Control: no-store'); if (!($c = car())) go('/xatirlat');
      if ($p === '/xatirlat') { rem_post($c); exit; } if ($p === '/xatirlat/edildi') { rem_done($c); exit; }
      if (q('SELECT 1 FROM reminders WHERE id=? AND car_id=?', [(int)$s('id', 12), $c['id']])->fetchColumn()) rem_del((int)$s('id', 12)); go('/xatirlat');
    case '/servis/link': if ($c = car()) q('UPDATE cars SET pub=? WHERE id=?', [$s('on') === '1' ? bin2hex(random_bytes(8)) : null, $c['id']]); go('/servis');
    case '/masinim/sec': $pick($s('id', 9)); go('/masinim'); // icazə car() içində yoxlanır
    case '/masinim/hava': if ($c = me()) q('UPDATE cars SET city=? WHERE id=?', [isset(CITY[$s('city', 20)]) ? $s('city', 20) : null, $c['id']]); go('/masinim#hava');
    case '/masinim/sil': if (($c = car()) && car_delete($c)) $cookie('', 1); $pick('', 1); go('/masinim');
    case '/masinim':
      $in = $err = []; foreach (['make', 'model', 'year', 'km', 'monthly', 'oil_km', 'oil_int', 'ins', 'insp'] as $k) $in[$k] = $s($k, 40);
      foreach (['make', 'model'] as $k) if ($in[$k] === '') $err[$k] = 'Bu xananı doldur.';
      foreach (['year' => [1950, (int)date('Y') + 1, 1], 'km' => [0, 2000000, 1], 'monthly' => [0, 30000, 1], 'oil_km' => [0, 2000000, 0], 'oil_int' => [1000, 40000, 0]] as $k => [$lo, $hi, $req]) if ($in[$k] === '' ? $req : (!ctype_digit($in[$k]) || $in[$k] < $lo || $in[$k] > $hi)) $err[$k] = 'Rəqəm ' . num($lo) . ' ilə ' . num($hi) . ' arasında olmalıdır.';
      if (!$err && $in['oil_km'] !== '' && (int)$in['oil_km'] > (int)$in['km']) $err['oil_km'] = 'Bu, indiki yürüşdən çox ola bilməz.';
      if (!$err && $in['oil_km'] !== '' && $in['oil_int'] === '') $err['oil_int'] = 'Neçə km-dən bir dəyişildiyini yaz.';
      foreach (['ins', 'insp'] as $k) if ($in[$k] !== '') { $d = DateTime::createFromFormat('!Y-m-d', $in[$k]); if (!$d || $d->format('Y-m-d') !== $in[$k] || (int)$d->format('Y') < 2000 || (int)$d->format('Y') > 2100) $err[$k] = 'Tarixi düzgün yaz.'; }
      $me = me(); $add = $me && $s('yeni') === '1'; $c = $add ? null : car(); if ($add && !$err && count(cars($me)) >= 8) $err['make'] = 'Ən çoxu 8 maşın əlavə etmək olar.'; if ($err) { http_response_code(422); v_car($c, true, $err, $in); exit; }
      $oil = $in['oil_km'] !== ''; $a = [$in['make'], $in['model'], (int)$in['year'], (int)$in['km'], date('Y-m-d'), (int)$in['monthly'], $oil ? (int)$in['oil_km'] : null, $oil ? (int)$in['oil_int'] : null, $in['ins'] ?: null, $in['insp'] ?: null];
      if ($c) q('UPDATE cars SET make=?,model=?,year=?,km=?,km_at=?,monthly=?,oil_km=?,oil_int=?,ins=?,insp=? WHERE id=?', [...$a, $c['id']]);
      elseif ($add) { q('INSERT INTO cars (make,model,year,km,km_at,monthly,oil_km,oil_int,ins,insp,token,owner,created) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)', [...$a, hash('sha256', random_bytes(32)), $me['id'], date('Y-m-d H:i:s')]); $pick((string)db()->lastInsertId()); }
      else { $t = bin2hex(random_bytes(24)); q('INSERT INTO cars (make,model,year,km,km_at,monthly,oil_km,oil_int,ins,insp,token,tg_code,created) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)', [...$a, hash('sha256', $t), bin2hex(random_bytes(8)), date('Y-m-d H:i:s')]); $cookie($t, time() + 86400 * 390); }
      go('/masinim');
  }
  out([], 404);
}
if ($setup) { v_connect(); exit; }
if ($p === '/api/mesaj') out(['text' => me()['last_msg'] ?? 'Maşının üçün xatırlatma var.']);
if ($p === '/api/kamera') out(cams(cam_me()));
if ($p === '/sitemap.xml') { header('Content-Type: application/xml'); echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'; foreach (array_merge(['/', '/yolda', '/surus', '/park', '/kod', '/lampa', '/elamet', '/analiz', '/almadan', '/gomruk', '/vin', '/haqqinda'], array_map(fn($k) => "/marka/$k", array_keys(brands())), array_column(all_pages(), 'url')) as $u) echo '<url><loc>', h(cfg('url') . $u), '</loc></url>'; echo '</urlset>'; exit; }
if ($p === '/hesabat') {
  header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
  if (!cfg('admin_pass_hash') || ($_SERVER['PHP_AUTH_USER'] ?? '') !== 'admin' || !allow(200) || !password_verify($_SERVER['PHP_AUTH_PW'] ?? '', cfg('admin_pass_hash'))) { header('WWW-Authenticate: Basic realm="UstaKod"'); v_msg(401, 'Giriş', 'Parol lazımdır.'); exit; }
  v_report(); exit;
}
if (!preg_match('/bot|crawl|spider|curl|^$/i', $_SERVER['HTTP_USER_AGENT'] ?? '')) q('INSERT IGNORE INTO visits (day,visitor) VALUES (?,?)', [date('Y-m-d'), who(($_SERVER['HTTP_USER_AGENT'] ?? '') . date('Y-m-d'))]);
$x = explode('/', substr($p, 1)); $n = count($x); $id = $x[1] ?? '';
if ($n === 2 && $x[0] === 'kod' && $id !== strtoupper($id) && (isset(codes()[strtoupper($id)]) || brand_codes(strtoupper($id)))) { header('Location: /kod/' . strtoupper($id), true, 301); exit; }
if ($p === '/offline.json') out(offline_list());
if (preg_match('~^/(masinim|xerc|xatirlat|servis|s/)~', $p)) header('Cache-Control: no-store');
match (true) {
  $p === '/' => v_home(), $p === '/kod' => v_codes(), $p === '/lampa' => v_lamps(), $p === '/elamet' => v_symptoms(),
  $p === '/axtar' => v_search(is_string($_GET['q'] ?? null) ? mb_substr(trim(mb_scrub($_GET['q'])), 0, 60) : ''),
  $p === '/masinim' => isset($_GET['marka']) ? v_car_vin(car()) : (me() && isset($_GET['yeni']) ? v_car(null, true) : v_car(car(), isset($_GET['duzelt']))),
  $p === '/vin' => v_vin(), $p === '/analiz' => v_analyze(), $p === '/almadan' => v_buy(), $p === '/gomruk' => v_customs(), $p === '/xerc' => v_cost(car()),
  $p === '/xatirlat' => v_rem(car()), $p === '/servis' => v_service(car()), $p === '/yolda' => v_road(), $p === '/park' => v_park(), $p === '/surus' => (function () { header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://tile.openstreetmap.org; frame-ancestors 'none'; base-uri 'none'; form-action 'self'"); v_drive(); })(), $p === '/offline' => v_offline(),
  $n === 2 && $x[0] === 's' && preg_match('/^[0-9a-f]{16}$/', $id) && ($sc = q('SELECT * FROM cars WHERE pub=?', [$id])->fetch()) => (function () use ($sc) { header('X-Robots-Tag: noindex, nofollow'); v_service($sc, true); })(),
  $p === '/haqqinda' => v_about(is_string($_GET['s'] ?? null) ? mb_substr(mb_scrub($_GET['s']), 0, 80) : '', isset($_GET['ok'])),
  $n === 2 && $x[0] === 'kod' && isset(codes()[$id]) => detail(codes()[$id], 1),
  $n === 2 && $x[0] === 'kod' && (bool)brand_codes($id) => v_pick($id),
  $n === 2 && $x[0] === 'marka' && isset(brands()[$id]) => v_brand($id),
  $n === 3 && $x[0] === 'marka' && isset(brands()[$id]['codes'][$x[2]]) => detail(brands()[$id]['codes'][$x[2]], 1),
  $n === 2 && $x[0] === 'lampa' && isset(lamps()[$id]) => detail(lamps()[$id], 2),
  $n === 2 && $x[0] === 'elamet' && isset(symptoms()[$id]) => detail(symptoms()[$id], 3),
  default => v_msg(404, 'Səhifə tapılmadı', 'Kodu yoxla və ya ana səhifədən axtar.'),
};
