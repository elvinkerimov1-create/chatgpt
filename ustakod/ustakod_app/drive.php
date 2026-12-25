<?php // Sürüş rejimi: stasionar kameralar. Siyahı telefona bütöv gedir, sürücünün yeri serverə göndərilmir
declare(strict_types=1);
const CAM_MIN = 3;     // hamıya görünmək üçün: son 7 səsdə "var" ilə "yox" arasında fərq
const CAM_NEAR = 150;  // metr, bu məsafədə və eyni istiqamətdə olan qeyd eyni kamera sayılır
const CAM_LIM = [30, 40, 50, 60, 70, 80, 90, 100, 110, 120];

function cam_me(bool $make = false, bool $secure = true): string { // ad-ünvansız təsadüfi nömrə, bir nəfər bir səs
  $t = $_COOKIE['surucu'] ?? ''; if (is_string($t) && preg_match('/^[0-9a-f]{32}$/', $t)) return hash('sha256', $t); if (!$make) return '';
  $t = bin2hex(random_bytes(16)); if (!headers_sent()) setcookie('surucu', $t, ['expires' => time() + 86400 * 390, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']); return hash('sha256', $t);
}
function cam_m(int $la, int $lo, int $la2, int $lo2): float { return hypot(($la2 - $la) * 1.11195, ($lo2 - $lo) * 1.11195 * cos(deg2rad($la / 1e5))); }
function cam_turn(int $a, int $b): int { $d = abs($a - $b) % 360; return min($d, 360 - $d); }
/** Siyahı: [id, en·1e5, uzunluq·1e5, istiqamət, hədd|null, 1 təsdiqlənib / 0 yalnız mənim qeydim] */
function cams(string $me): array {
  $v = []; foreach (q('SELECT * FROM cam_votes ORDER BY id DESC') as $r) $v[$r['cam_id']][] = $r; $o = [];
  foreach (q('SELECT * FROM cams ORDER BY id') as $c) {
    $all = $v[$c['id']] ?? []; $last = array_slice($all, 0, 7); $sum = 0; $lim = []; $mine = null;
    foreach ($last as $r) { $sum += $r['yes'] ? 1 : -1; if ($r['yes'] && $r['lim']) $lim[(int)$r['lim']] = ($lim[(int)$r['lim']] ?? 0) + 1; }
    if ($me !== '') foreach ($all as $r) if ($r['voter'] === $me) $mine = $r;
    if ($sum < CAM_MIN && !($mine && $mine['yes'])) continue;
    ksort($lim); $top = $lim ? array_search(max($lim), $lim, true) : null; // bərabər olsa, aşağı hədd
    $o[] = [(int)$c['id'], (int)$c['lat'], (int)$c['lon'], (int)$c['dir'], $top, $sum >= CAM_MIN ? 1 : 0];
  }
  return $o;
}
function cam_vote(int $id, string $me, int $yes, ?int $lim = null): void {
  q('DELETE FROM cam_votes WHERE cam_id=? AND voter=?', [$id, $me]); q('INSERT INTO cam_votes (cam_id,voter,yes,lim,day) VALUES (?,?,?,?,?)', [$id, $me, $yes, $lim, date('Y-m-d')]);
  if (!q('SELECT 1 FROM cam_votes WHERE cam_id=? AND yes=1', [$id])->fetchColumn()) { q('DELETE FROM cam_votes WHERE cam_id=?', [$id]); q('DELETE FROM cams WHERE id=?', [$id]); }
}
/** Yeni qeyd və ya yaxındakı eyni kameraya səs. Yer Azərbaycandan kənardırsa, null */
function cam_add(string $la, string $lo, string $dir, string $me): ?int {
  foreach ([$la, $lo, $dir] as $x) if (!preg_match('/^\d{1,3}(\.\d{1,8})?$/', $x)) return null;
  $la = (int)round((float)$la * 1e5); $lo = (int)round((float)$lo * 1e5); $dir = (int)round((float)$dir) % 360;
  if ($la < 3830000 || $la > 4195000 || $lo < 4470000 || $lo > 5070000) return null; $id = null; $best = CAM_NEAR;
  foreach (q('SELECT * FROM cams WHERE lat BETWEEN ? AND ? AND lon BETWEEN ? AND ?', [$la - 200, $la + 200, $lo - 250, $lo + 250]) as $c) { $m = cam_m($la, $lo, (int)$c['lat'], (int)$c['lon']); if ($m <= $best && cam_turn($dir, (int)$c['dir']) <= 45) { $best = $m; $id = (int)$c['id']; } }
  if (!$id) { q('INSERT INTO cams (lat,lon,dir,day) VALUES (?,?,?,?)', [$la, $lo, $dir, date('Y-m-d')]); $id = (int)db()->lastInsertId(); }
  cam_vote($id, $me, 1); return $id;
}
function cam_lim(int $id, string $me, int $lim): bool { return $me !== '' && in_array($lim, CAM_LIM, true) && q('UPDATE cam_votes SET lim=? WHERE cam_id=? AND voter=? AND yes=1', [$lim, $id, $me])->rowCount() > 0; }

function v_drive(): void {
  $chips = ''; foreach (CAM_LIM as $l) $chips .= "<button type=\"button\" data-lim=\"$l\">$l</button>";
  page('Sürüş: kamera xəbərdarlığı', 'Sürüş', 'Kameraya yaxınlaşanda səslə xəbər verir.', '<div class="w c" id="drive"><div data-off><button class="btn sos" type="button" data-start>Başla</button><p class="mut" style="margin-top:8px" data-count>Kamera siyahısı yüklənir…</p><h2>Yola çıxmazdan əvvəl</h2><ul><li>Telefonu tutacağa qoy, səsi aç, enerjiyə qoş.</li><li>Səhifə açıq qalmalıdır. Başqa proqrama keçsən və ya ekran sönsə, xəbərdarlıq dayanır.</li><li>Düymələrə sürücü yox, sərnişin bassın.</li></ul></div>'
    . '<div data-on hidden><div class="spd"><b data-speed>0</b><span>km/saat</span></div><div class="cam" data-cam role="status">Yer axtarılır…</div><button class="btn k" type="button" data-add>Burada kamera var</button><div data-ask hidden><p style="margin-top:12px"><b>Nişanda hədd neçədir?</b> Bilmirsənsə, basma.</p><div class="chips sw">' . $chips . '</div></div><button class="btn" type="button" data-no hidden>Orada kamera yox idi</button><p class="mut" role="status" data-st style="margin-top:8px"></p><div class="row"><button class="btn" type="button" data-mute aria-pressed="false">Səsi bağla</button><button class="btn" type="button" data-stop>Bitir</button></div></div>'
    . '<h2>Kameralar haradan gəlir?</h2><p>Sürücülərin özlərindən. Yeni yer əvvəl yalnız səndə xəbər verir, ' . CAM_MIN . ' nəfər eyni yeri qeyd edəndən sonra hamıda işləyir. Yalnız stasionar kameraları qeyd et.</p><div class="q"><b>Siyahı tam deyil.</b> Xəbərdarlıq gəlməməsi kamera olmaması demək deyil. Həmişə yol nişanına bax və həddi aşma.</div><p class="mut" style="margin-top:14px">Yerin telefonda hesablanır. Bizə yalnız “Burada kamera var” basanda həmin nöqtə, istiqamət və hədd gəlir, adın və marşrutun yox. Sürət GPS ilə ölçülür, spidometrdən bir az fərqlənə bilər.</p></div><script src="/surus.js?' . filemtime(PUB . '/surus.js') . '" defer></script>');
}
