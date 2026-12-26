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
function cam_turn(int $a, int $b): int { if ($a < 0 || $b < 0) return 0; $d = abs($a - $b) % 360; return min($d, 360 - $d); }
/** Siyahı: [id, en·1e5, uzunluq·1e5, istiqamət (-1: hər ikisi), hədd|null, 1 təsdiqlənib / 0 yalnız mənim qeydim] */
function cams(string $me): array {
  $v = []; foreach (q('SELECT * FROM cam_votes ORDER BY id DESC') as $r) $v[$r['cam_id']][] = $r; $o = [];
  foreach (q('SELECT * FROM cams ORDER BY id') as $c) {
    $all = $v[$c['id']] ?? []; $last = array_slice($all, 0, 7); $sum = 0; $lim = []; $mine = null;
    foreach ($last as $r) { $sum += $r['yes'] ? 1 : -1; if ($r['yes'] && $r['lim']) $lim[(int)$r['lim']] = ($lim[(int)$r['lim']] ?? 0) + 1; }
    if ($me !== '') foreach ($all as $r) if ($r['voter'] === $me) $mine = $r;
    // OpenStreetMap kamerası dərhal görünür, 3 "yox" səsi gizlədir; "yox" deyən özü daha görmür
    $ok = $c['osm'] ? $sum > -CAM_MIN : $sum >= CAM_MIN; if ($mine && !$mine['yes'] || !$ok && !$mine) continue;
    ksort($lim); $top = $lim ? array_search(max($lim), $lim, true) : null; // bərabər olsa, aşağı hədd
    if ($c['osm'] && ($lim[$top] ?? 0) < CAM_MIN) $top = $c['lim'] ? (int)$c['lim'] : null; if ($mine && $mine['lim']) $top = (int)$mine['lim']; // öz yazdığı hədd özündə dərhal işləyir
    $o[] = [(int)$c['id'], (int)$c['lat'], (int)$c['lon'], (int)$c['dir'], $top, $ok ? 1 : 0];
  }
  return $o;
}
function cam_vote(int $id, string $me, int $yes, ?int $lim = null): void {
  q('DELETE FROM cam_votes WHERE cam_id=? AND voter=?', [$id, $me]); q('INSERT INTO cam_votes (cam_id,voter,yes,lim,day) VALUES (?,?,?,?,?)', [$id, $me, $yes, $lim, date('Y-m-d')]);
  if (!q('SELECT osm FROM cams WHERE id=?', [$id])->fetchColumn() && !q('SELECT 1 FROM cam_votes WHERE cam_id=? AND yes=1', [$id])->fetchColumn()) { q('DELETE FROM cam_votes WHERE cam_id=?', [$id]); q('DELETE FROM cams WHERE id=?', [$id]); }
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
function cam_lim(int $id, string $me, int $lim): bool {
  if ($me === '' || !in_array($lim, CAM_LIM, true) || !in_array($id, array_column(cams($me), 0), true)) return false;
  if (!q('SELECT 1 FROM cam_votes WHERE cam_id=? AND voter=? AND yes=1', [$id, $me])->fetchColumn()) cam_vote($id, $me, 1); q('UPDATE cam_votes SET lim=? WHERE cam_id=? AND voter=? AND yes=1', [$lim, $id, $me]); return true;
}

/* ---------- OpenStreetMap (ODbL) ---------- */
const OSM_Q = '[out:json][timeout:40];area["ISO3166-1"="AZ"][admin_level=2]->.a;node(area.a)[highway=speed_camera]->.c;rel(area.a)[type=enforcement][enforcement=maxspeed]->.r;.r out body;node(r.r:"device")->.d;(.c;.d;)->.e;.e out body;way(around.e:30)[highway~"^(motorway|trunk|primary|secondary|tertiary|unclassified|residential|living_street|service)(_link)?$"];out tags geom;';
/** Kameranın dayandığı yol(lar): [[məsafə, istiqamət, birtərəflidir, xidməti yoldur, hədd|null], …] */
function osm_near(array $n, array $ways): array {
  $a = []; $k = cos(deg2rad($n['lat'])) * 111195;
  foreach ($ways as $w) {
    $best = [1e9, 0]; $g = $w['geometry'] ?? [];
    for ($i = 1; $i < count($g); $i++) {
      [$ax, $ay, $bx, $by] = [($g[$i - 1]['lon'] - $n['lon']) * $k, ($g[$i - 1]['lat'] - $n['lat']) * 111195, ($g[$i]['lon'] - $n['lon']) * $k, ($g[$i]['lat'] - $n['lat']) * 111195]; $dx = $bx - $ax; $dy = $by - $ay;
      $l = $dx * $dx + $dy * $dy; $t = $l ? max(0, min(1, -($ax * $dx + $ay * $dy) / $l)) : 0; $m = hypot($ax + $t * $dx, $ay + $t * $dy); if ($m < $best[0]) $best = [$m, (int)round(rad2deg(atan2($dx, $dy)) + 360) % 360];
    }
    if ($best[0] > 30) continue; $o = $w['tags']['oneway'] ?? (($w['tags']['highway'] ?? '') === 'motorway' ? 'yes' : ''); $h = $w['tags']['highway'] ?? '';
    $a[] = [$best[0], $o === '-1' ? ($best[1] + 180) % 360 : $best[1], in_array($o, ['yes', '1', 'true', '-1'], true), in_array($h, ['service', 'living_street'], true), $w['tags']['maxspeed'] ?? null];
  }
  if (array_filter($a, fn($x) => !$x[3])) $a = array_filter($a, fn($x) => !$x[3]); if (!$a) return [];
  $min = min(array_column($a, 0)); return array_values(array_filter($a, fn($x) => $x[0] < $min + ($min < 1 ? 1 : 5))); // yolun üstündəki nöqtə dəqiqdir, kənardakı üçün 5 m ehtiyat
}
/** Yolun hərəkət istiqaməti; ikitərəfli və ya qeyri-müəyyən yolda -1 */
function osm_dir(array $a): int {
  if (!$a) return -1; foreach ($a as $x) if (!$x[2] || cam_turn($x[1], $a[0][1]) > 45) return -1; return $a[0][1];
}
/** Kameradakı hədlərin çoxu köhnədir, ona görə yalnız yolun öz həddi ilə eyni olanda etibar edirik */
function osm_lim(string $l, array $a): ?int {
  $r = array_unique(array_filter(array_column($a, 4))); return count($r) === 1 && reset($r) === $l && ctype_digit($l) && in_array((int)$l, CAM_LIM, true) ? (int)$l : null;
}
function osm_cams(string $json): ?array { // [osm nömrəsi, en, uzunluq, istiqamət, hədd|null]
  $d = json_decode($json, true); if (!is_array($d['elements'] ?? null) || isset($d['remark'])) return null; $n = $w = $rl = $o = [];
  foreach ($d['elements'] as $x) if ($x['type'] === 'node') $n[] = $x; elseif ($x['type'] === 'way') $w[] = $x; else foreach ($x['members'] ?? [] as $m) if ($m['role'] === 'device') $rl[$m['ref']] = $x['tags']['maxspeed'] ?? null;
  foreach ($n as $x) {
    $a = osm_near($x, $w); $l = osm_lim((string)($x['tags']['maxspeed'] ?? $rl[$x['id']] ?? ''), $a);
    $c = [(int)$x['id'], (int)round($x['lat'] * 1e5), (int)round($x['lon'] * 1e5), osm_dir($a), $l];
    foreach ($o as &$y) if (cam_m($y[1], $y[2], $c[1], $c[2]) <= 40 && ($y[3] < 0) === ($c[3] < 0) && cam_turn($y[3], $c[3]) <= 45) { if ($l && (!$y[4] || $l < $y[4])) $y[4] = $l; continue 2; } unset($y); $o[] = $c; // eyni yerdə iki qeyd: bir xəbərdarlıq
  }
  return $o;
}
/** Səslər və sürücü qeydləri qalır. Cavab şübhəli dərəcədə azdırsa, heç nəyə toxunmur */
function osm_sync(array $new): ?array {
  $old = []; foreach (q('SELECT * FROM cams') as $c) $c['osm'] ? $old[$c['osm']] = $c : $own[$c['id']] = $c; $own ??= []; if (!$new || count($new) < count($old) * .7) return null; $add = $del = 0;
  db()->beginTransaction();
  foreach ($new as [$osm, $la, $lo, $dir, $l]) {
    if (isset($old[$osm])) { q('UPDATE cams SET lat=?,lon=?,dir=?,lim=? WHERE id=?', [$la, $lo, $dir, $l, $old[$osm]['id']]); unset($old[$osm]); continue; }
    foreach ($own as $i => $c) if (cam_m($la, $lo, (int)$c['lat'], (int)$c['lon']) <= CAM_NEAR && cam_turn($dir, (int)$c['dir']) <= 45) { q('UPDATE cams SET osm=?,lat=?,lon=?,dir=?,lim=? WHERE id=?', [$osm, $la, $lo, $dir, $l, $i]); unset($own[$i]); $add++; continue 2; }
    q('INSERT INTO cams (osm,lat,lon,dir,lim,day) VALUES (?,?,?,?,?,?)', [$osm, $la, $lo, $dir, $l, date('Y-m-d')]); $add++;
  }
  foreach ($old as $c) if (q('SELECT 1 FROM cam_votes WHERE cam_id=? AND yes=1', [$c['id']])->fetchColumn()) q('UPDATE cams SET osm=NULL,lim=NULL WHERE id=?', [$c['id']]); else { q('DELETE FROM cam_votes WHERE cam_id=?', [$c['id']]); q('DELETE FROM cams WHERE id=?', [$c['id']]); $del++; }
  db()->commit(); setting('osm_day', date('Y-m-d')); return [count($new), $add, $del];
}
function osm_run(): string {
  $c = curl_init('https://overpass-api.de/api/interpreter'); curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POSTFIELDS => http_build_query(['data' => OSM_Q]), CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => 55, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_USERAGENT => 'speed-camera-import/1.0']);
  $r = osm_cams((string)curl_exec($c)); if ($r === null) return 'cavab alınmadı (' . curl_getinfo($c, CURLINFO_RESPONSE_CODE) . '), köhnə siyahı qalır'; $s = osm_sync($r);
  return $s ? "cəmi $s[0], yeni $s[1], silinən $s[2]" : 'kamera şübhəli dərəcədə azdır, köhnə siyahı qalır: ' . count($r);
}

/* ---------- Yol və ünvan: OpenStreetMap əsaslı pulsuz xidmətlər, sorğu bizim serverdən gedir ---------- */
/** Xidmətlərin qaydası: bütün saytdan saniyədə 1 sorğu. Növbə uzundursa, null */
function calm_get(string $name, string $url): ?string {
  $f = @fopen(sys_get_temp_dir() . '/uk-' . substr(hash('sha256', APP . $name), 0, 16), 'c+'); if (!$f) return null;
  for ($i = 0; !flock($f, LOCK_EX | LOCK_NB); $i++) { if ($i > 30) return null; usleep(100000); }
  $w = (float)stream_get_contents($f) + 1.1 - microtime(true); if ($w > 0) usleep((int)(min($w, 1.1) * 1e6));
  $c = curl_init($url); curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 9, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_USERAGENT => 'car-route/1.0']);
  ftruncate($f, 0); rewind($f); fwrite($f, (string)microtime(true)); fflush($f); flock($f, LOCK_UN); fclose($f); $r = curl_exec($c); return is_string($r) && $r !== '' ? $r : null;
}
function in_az(float $la, float $lo): bool { return $la > 38.3 && $la < 41.95 && $lo > 44.7 && $lo < 50.7; }
function point(string $v): ?array { return preg_match('/^(\d{2}\.\d{1,6}),(\d{2}\.\d{1,6})$/', $v, $m) && in_az((float)$m[1], (float)$m[2]) ? [(float)$m[1], (float)$m[2]] : null; }
/** ['g' => sıxılmış xətt, 'm' => metr, 's' => saniyə] və ya səbəb. Başlanğıc və son nöqtə heç yerdə saxlanılmır */
function route(string $a, string $b, ?callable $get = null): array|string {
  $a = point($a); $b = point($b); if (!$a || !$b) return 'yer';
  $r = ($get ?? 'calm_get')('yol', sprintf('https://routing.openstreetmap.de/routed-car/route/v1/driving/%.5F,%.5F;%.5F,%.5F?overview=full&geometries=polyline&steps=false', $a[1], $a[0], $b[1], $b[0]));
  $d = json_decode((string)$r, true); if (in_array($d['code'] ?? '', ['NoRoute', 'NoSegment'], true)) return 'yox'; $x = $d['routes'][0] ?? null;
  return ($d['code'] ?? '') === 'Ok' && is_string($x['geometry'] ?? null) ? ['g' => $x['geometry'], 'm' => (int)round($x['distance']), 's' => (int)round($x['duration'])] : 'xidmət';
}
/** [[ad, ünvan, en, uzunluq], …]; nəticə 30 gün yadda qalır, kimin axtardığı yazılmır */
function places(string $s, ?callable $get = null): ?array {
  $s = preg_replace('/\s+/u', ' ', trim($s)); if (mb_strlen($s) < 3) return []; $key = substr(hash('sha256', 'yer|' . mb_strtolower(strtr($s, ['İ' => 'i', 'I' => 'ı']))), 0, 40);
  if (($v = q('SELECT v FROM cache WHERE k=? AND day>?', [$key, date('Y-m-d', strtotime('-30 days'))])->fetchColumn()) !== false) return json_decode($v, true);
  $d = json_decode((string)($get ?? 'calm_get')('yer', 'https://nominatim.openstreetmap.org/search?' . http_build_query(['q' => $s, 'format' => 'jsonv2', 'countrycodes' => 'az', 'limit' => 6, 'accept-language' => 'az'])), true); if (!is_array($d) || isset($d['error'])) return null;
  $o = []; foreach ($d as $x) { $la = round((float)($x['lat'] ?? 0), 5); $lo = round((float)($x['lon'] ?? 0), 5); if (!in_az($la, $lo)) continue; $p = array_map('trim', explode(',', (string)($x['display_name'] ?? ''))); $n = ($x['name'] ?? '') ?: ($p[0] ?? ''); if ($p && $p[0] === $n) array_shift($p);
    $p = array_values(array_filter($p, fn($y) => $y !== 'Azərbaycan' && !preg_match('/^\d{4}$/', $y))); $o[] = [mb_substr($n, 0, 80), mb_substr(implode(', ', array_slice($p, 0, 4)), 0, 120), $la, $lo]; }
  q('DELETE FROM cache WHERE k=?', [$key]); q('INSERT IGNORE INTO cache (k,v,day) VALUES (?,?,?)', [$key, json_encode($o, JSON_UNESCAPED_UNICODE), date('Y-m-d')]); return $o;
}

function v_drive(): void {
  $day = setting('osm_day');
  $chips = ''; foreach (CAM_LIM as $l) $chips .= "<button type=\"button\" data-lim=\"$l\">$l</button>";
  page('Sürüş: kamera xəbərdarlığı', 'Sürüş', 'Kameraya yaxınlaşanda səslə xəbər verir.', '<div class="w c" id="drive"><div class="chips sw" data-view><button type="button" data-v="speed" aria-pressed="true">Sürət</button><button type="button" data-v="map" aria-pressed="false">Xəritə</button></div><div data-map hidden><form data-find><label for="to">Hara gedirsən?</label><div class="to"><input id="to" type="search" maxlength="80" autocomplete="off" enterkeyhint="search" placeholder="Gənclik Mall"><button class="btn k">Tap</button></div><div data-list role="status"></div></form><div id="map" role="region" aria-label="Kamera xəritəsi"></div><p class="mut" role="status" data-mapst></p><div data-route hidden><div class="q"><b data-sum></b><br><span data-dest></span></div><div class="row"><a class="btn" rel="noopener" data-waze href="#">Waze-də aç</a><button class="btn" type="button" data-clear>Yolu sil</button></div><details data-cams><summary><span><b>Yoldakı kameralar</b></span></summary><div></div></details><p class="mut">Vaxt tıxac nəzərə alınmadan hesablanır. Waze-ə keçəndə bizim xəbərdarlıq dayanır.</p></div><button class="btn" type="button" data-me>Yerimi göstər</button></div><div data-off><button class="btn sos" type="button" data-start>Başla</button><p class="mut" style="margin-top:8px" data-count>Kamera siyahısı yüklənir…</p><h2>Yola çıxmazdan əvvəl</h2><ul><li>Telefonu tutacağa qoy, səsi aç, enerjiyə qoş.</li><li>Səhifə açıq qalmalıdır. Başqa proqrama keçsən və ya ekran sönsə, xəbərdarlıq dayanır.</li><li>Düymələrə sürücü yox, sərnişin bassın.</li></ul></div>'
    . '<div data-on hidden><div class="spd"><b data-speed>0</b><span>km/saat</span></div><div class="cam" data-cam role="status">Yer axtarılır…</div><button class="btn k" type="button" data-add>Burada kamera var</button><div data-ask hidden><p style="margin-top:12px"><b>Nişanda hədd neçədir?</b> Bilmirsənsə, basma.</p><div class="chips sw">' . $chips . '</div></div><button class="btn" type="button" data-no hidden>Orada kamera yox idi</button><p class="mut" role="status" data-st style="margin-top:8px"></p><div class="row"><button class="btn" type="button" data-mute aria-pressed="false">Səsi bağla</button><button class="btn" type="button" data-stop>Bitir</button></div></div>'
    . '<h2>Kameralar haradan gəlir?</h2><p>' . ($day ? 'Açıq xəritədən və sürücülərdən. Xəritədən gələnlər: <a href="https://www.openstreetmap.org/copyright" rel="noopener">© OpenStreetMap contributors</a>, ODbL lisenziyası, yenilənib: ' . date('d.m.Y', strtotime($day)) . '.</p><p>Sənin qeydin' : 'Sürücülərin özlərindən. Yeni yer') . ' əvvəl yalnız səndə xəbər verir, ' . CAM_MIN . ' nəfər eyni yeri qeyd edəndən sonra hamıda işləyir. Yalnız stasionar kameraları qeyd et.</p><p>Sürət həddi yalnız xəritədəki iki qeyd eyni olanda yazılır, qalanlarında “hədd bilinmir”. Xəritədə kameraya basıb düzgün həddi yaza bilərsən: səndə dərhal, ' . CAM_MIN . ' nəfər eyni rəqəmi yazanda hamıda dəyişir.</p><div class="q"><b>Siyahı tam deyil.</b> Xəbərdarlıq gəlməməsi kamera olmaması demək deyil. Həmişə yol nişanına bax və həddi aşma.</div><p class="mut" style="margin-top:14px">Yerin telefonda hesablanır. Bizə yalnız “Burada kamera var” basanda həmin nöqtə, istiqamət və hədd gəlir, adın və marşrutun yox. Sürət GPS ilə ölçülür, spidometrdən bir az fərqlənə bilər.</p></div><script src="/surus.js?' . filemtime(PUB . '/surus.js') . '" defer></script>');
}
