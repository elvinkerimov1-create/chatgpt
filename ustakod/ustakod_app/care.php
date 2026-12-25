<?php // Xatırlatmalar, servis kitabçası, bir neçə maşın, hava, yolda kömək, parkinq
declare(strict_types=1);

/* ---------- Xatırlatmalar ---------- */
// açar => [ad, ay təkrarı, km təkrarı, məsləhət]
const REM = [
  'lic' => ['Sürücülük vəsiqəsi', null, null, 'Vəsiqənin üstündəki bitmə tarixini yaz.'],
  'winter' => ['Qış təkərlərini tax', 12, null, 'Gündəlik temperatur 7 dərəcədən aşağı düşəndə qış təkəri daha yaxşı tutur.'],
  'summer' => ['Yay təkərlərini tax', 12, null, 'Havalar davamlı isinəndə dəyiş.'],
  'brake' => ['Əyləc mayesi', 24, null, 'Bir çox istehsalçı 2 ildən bir dəyişməyi tövsiyə edir. Kitabçaya bax.'],
  'cool' => ['Antifriz', null, null, 'Müddət növündən asılıdır, kitabçaya və mayenin qabına bax.'],
  'air' => ['Hava filtri', 12, null, 'Tozlu yolda daha tez çirklənir.'],
  'cabin' => ['Salon filtri', 12, null, 'Pis iy və zəif üfürmə də dəyişmə əlamətidir.'],
  'plug' => ['Alışma şamları', null, null, 'Müddət şamın növündən asılıdır, kitabçaya bax.'],
  'belt' => ['Vaxt qayışı (remen)', null, null, 'Kitabçadakı həddi keçmə: qırılsa, mühərrik zədələnə bilər. Zəncirli mühərrikdə bu qayış yoxdur.'],
  'gear' => ['Sürət qutusunun yağı', null, null, 'Qutunun növündən asılıdır, kitabçaya bax.'],
  'batt' => ['Akkumulyatoru yoxlat', 12, null, 'Qışdan əvvəl yoxlatmaq yaxşıdır.'],
  'other' => ['Başqa', null, null, 'Adını özün yaz.'],
];
function rem_title(array $r): string { return $r['kind'] === 'other' && $r['title'] !== '' ? $r['title'] : (REM[$r['kind']][0] ?? 'Xatırlatma'); }
function rems(int $car): array { return q('SELECT * FROM reminders WHERE car_id=? ORDER BY CASE WHEN due IS NULL THEN 1 ELSE 0 END, due, km', [$car])->fetchAll(); }
/** Göndərilməli olanlar, due() ilə eyni quruluşda */
function due_rems(array $rows, array $c, string $today): array {
  $o = []; $name = trim("{$c['make']} {$c['model']}");
  foreach ($rows as $r) {
    $t = rem_title($r);
    if ($r['due'] && ($l = days_to($r['due'], $today)) >= 0 && $l <= 30) { foreach ([0, 1, 7, 30] as $s) if ($l <= $s) break; $o[] = ["r{$r['id']}", $r['due'], $s, "$name: $t. " . ($l ? "$l gün qalıb" : 'Vaxtı bu gündür') . ' (' . date('d.m.Y', strtotime($r['due'])) . ').']; }
    if ($r['km'] && ($l = (int)$r['km'] - km_now($c, $today)) <= 500) $o[] = ["r{$r['id']}", (string)$r['km'], $l > 0 ? 500 : 0, "$name: $t. " . ($l > 0 ? 'Təxminən ' . num($l) . ' km qalıb.' : 'Vaxtı çatıb (' . num((int)$r['km']) . ' km).')];
  }
  return $o;
}
function rem_left(array $r, array $c, string $today): array { // [mətn, gecikib]
  $p = []; $late = false;
  if ($r['due']) { $l = days_to($r['due'], $today); $p[] = date('d.m.Y', strtotime($r['due'])) . ', ' . ($l > 0 ? "$l gün qalıb" : ($l ? 'vaxtı keçib' : 'bu gün')); $late = $l <= 7; }
  if ($r['km']) { $l = (int)$r['km'] - km_now($c, $today); $p[] = num((int)$r['km']) . ' km, ' . ($l > 0 ? 'təxminən ' . num($l) . ' km qalıb' : 'vaxtı çatıb'); $late = $late || $l <= 500; }
  return [implode(' · ', $p), $late];
}
function post_s(string $k, int $n = 20): string { return is_string($_POST[$k] ?? null) ? mb_substr(trim(mb_scrub($_POST[$k])), 0, $n) : ''; }
function int_in(string $v, int $lo, int $hi): ?int { $v = preg_replace('/\s+/u', '', $v); return ctype_digit($v) && strlen($v) < 9 && $v >= $lo && $v <= $hi ? (int)$v : null; }
function day_ok(string $d): bool { $x = DateTime::createFromFormat('!Y-m-d', $d); return $x && $x->format('Y-m-d') === $d && $d >= '2000-01-01' && $d <= '2100-01-01'; }
function rem_post(array $c): void {
  $in = ['kind' => isset(REM[post_s('kind')]) ? post_s('kind') : 'other', 'title' => post_s('title', 60), 'due' => post_s('due'), 'km' => post_s('km'), 'mo' => post_s('mo'), 'ekm' => post_s('ekm')]; $err = [];
  if ($in['kind'] === 'other' && $in['title'] === '') $err['title'] = 'Adını yaz.';
  if ($in['due'] === '' && $in['km'] === '') $err['due'] = 'Tarix və ya yürüş yaz, biri bəsdir.'; elseif ($in['due'] !== '' && (!day_ok($in['due']) || $in['due'] < date('Y-m-d'))) $err['due'] = 'Gələcək tarix yaz.';
  if ($in['km'] !== '' && !int_in($in['km'], 1, 2000000)) $err['km'] = 'Yürüşü rəqəmlə yaz.';
  if ($in['mo'] !== '' && !int_in($in['mo'], 1, 240)) $err['mo'] = '1 ilə 240 ay arasında yaz.'; if ($in['ekm'] !== '' && !int_in($in['ekm'], 500, 300000)) $err['ekm'] = '500 ilə 300 000 km arasında yaz.';
  if (!$err && count(rems((int)$c['id'])) >= 40) $err['due'] = '40-dan çox xatırlatma olmaz, köhnələrini sil.';
  if ($err) { http_response_code(422); v_rem($c, $in, $err); return; }
  q('INSERT INTO reminders (car_id,kind,title,due,km,every_mo,every_km) VALUES (?,?,?,?,?,?,?)', [$c['id'], $in['kind'], $in['kind'] === 'other' ? $in['title'] : '', $in['due'] ?: null, int_in($in['km'], 1, 2000000), int_in($in['mo'], 1, 240), int_in($in['ekm'], 500, 300000)]); go('/xatirlat');
}
function rem_del(int $id): void { q('DELETE FROM reminders WHERE id=?', [$id]); q('DELETE FROM sent WHERE kind=?', ["r$id"]); }
function rem_done(array $c): void {
  $r = q('SELECT * FROM reminders WHERE id=? AND car_id=?', [(int)post_s('id'), $c['id']])->fetch(); if (!$r) go('/xatirlat'); $today = date('Y-m-d');
  $km = int_in(post_s('km'), 1, 2000000); $sum = str_replace([' ', ','], ['', '.'], post_s('sum')); $sum = preg_match('/^\d{1,6}(\.\d{1,2})?$/', $sum) ? (int)round((float)$sum * 100) : 0;
  q('INSERT INTO expenses (car_id,day,kind,qepik,cl,km,full,note) VALUES (?,?,?,?,?,?,?,?)', [$c['id'], $today, 'care', $sum, null, $km, 0, rem_title($r)]); if ($km) km_set($c, $km, $today);
  if ($r['every_mo'] || $r['every_km']) { q('UPDATE reminders SET due=?,km=? WHERE id=?', [$r['every_mo'] ? date('Y-m-d', strtotime("+{$r['every_mo']} months")) : null, $r['every_km'] ? ($km ?? km_now($c, $today)) + $r['every_km'] : null, $r['id']]); q('DELETE FROM sent WHERE kind=?', ["r{$r['id']}"]); } else rem_del((int)$r['id']);
  go('/xatirlat?ok=1');
}
function km_set(array $c, int $km, string $day): void { if ($km >= (int)$c['km'] && $day >= $c['km_at'] && $day <= date('Y-m-d')) q('UPDATE cars SET km=?,km_at=? WHERE id=?', [$km, $day, $c['id']]); }
function need_car(string $t, string $lead): void { page($t, $t, $lead, '<div class="w c"><div class="q">Əvvəl maşınını əlavə et, qeydiyyat lazım deyil.</div><a class="btn k" href="/masinim">Maşınımı əlavə et</a></div>', 4); }
function v_rem(?array $c, array $in = [], array $err = []): void {
  if (!$c) { need_car('Xatırlatmalar', 'Vəsiqə, təkər, maye və filtr vaxtını unutma.'); return; } $today = date('Y-m-d'); $b = '<div class="w c">' . (isset($_GET['ok']) ? '<div class="q sp" role="status">Yazıldı, servis kitabçasına da əlavə olundu.</div>' : '');
  foreach (rems((int)$c['id']) as $r) { [$t, $late] = rem_left($r, $c, $today); $rep = array_filter([$r['every_mo'] ? "{$r['every_mo']} aydan bir" : '', $r['every_km'] ? num((int)$r['every_km']) . ' km-dən bir' : '']);
    $b .= '<details class="rem"><summary><span><b>' . h(rem_title($r)) . '</b><small class="' . ($late ? 'err' : 'mut') . "\">$t</small></span></summary>" . ($rep ? '<p class="mut">Təkrar: ' . implode(', ', $rep) . '</p>' : '') . '<form method="post" action="/xatirlat/edildi"><input type="hidden" name="id" value="' . $r['id'] . '"><div class="two"><div><label>Yürüş, km<input name="km" inputmode="numeric" maxlength="9" placeholder="' . km_now($c, $today) . '"></label></div><div><label>Məbləğ, manat<input name="sum" inputmode="decimal" maxlength="10"></label></div></div><button class="btn k">Edildi</button></form><form method="post" action="/xatirlat/sil"><button class="lnk" name="id" value="' . $r['id'] . '">Sil</button></form></details>'; }
  $v = $in + ['kind' => 'lic', 'title' => '', 'due' => '', 'km' => '', 'mo' => '', 'ekm' => '']; $o = ''; foreach (REM as $k => [$t, $mo, $ekm, $hint]) $o .= "<option value=\"$k\" data-hint=\"$hint\" data-mo=\"$mo\"" . ($k === $v['kind'] ? ' selected' : '') . ">$t</option>";
  $f = fn($n, $l, $x, $t = 'text') => "<div data-f=\"$n\"><label for=\"m-$n\">$l</label><input id=\"m-$n\" name=\"$n\" type=\"$t\" value=\"" . h((string)$v[$n]) . "\" $x>" . (isset($err[$n]) ? '<p class="err" role="alert">' . $err[$n] . '</p>' : '') . '</div>';
  $b .= '<h2>Yeni xatırlatma</h2><form method="post" action="/xatirlat" id="rem"><label for="m-kind">Nə barədə?</label><select id="m-kind" name="kind">' . $o . '</select><p class="mut" id="hint">' . REM[$v['kind']][3] . '</p>' . $f('title', 'Adı (yalnız “Başqa” üçün)', 'maxlength="60"') . '<div class="two">' . $f('due', 'Tarix', '', 'date') . $f('km', 'və ya yürüş, km', 'inputmode="numeric" maxlength="9"') . $f('mo', 'Neçə aydan bir?', 'inputmode="numeric" maxlength="3" placeholder="təkrarsız"') . $f('ekm', 'Neçə km-dən bir?', 'inputmode="numeric" maxlength="7" placeholder="təkrarsız"') . '</div><button class="btn k">Əlavə et</button></form>';
  $me = me(); $has = $me['chat_id'] || q('SELECT 1 FROM push WHERE car_id=?', [$me['id']])->fetchColumn();
  $b .= $has ? '<p class="mut" style="margin-top:14px">30, 7, 1 gün qalmış və həmin gün, yürüşdə isə 500 km qalmış yazacağıq.</p>' : '<div class="q" style="margin-top:20px"><b>Bildiriş hələ qoşulmayıb.</b> <a href="/masinim#bildiris">Telegram-ı və ya brauzer bildirişini qoş</a>, yoxsa xatırlatma gəlməyəcək.</div>';
  page('Xatırlatmalar', 'Xatırlatmalar', trim("{$c['make']} {$c['model']}") . ' üçün', $b . '<p class="mut">Yağ, sığorta və texniki baxış <a href="/masinim?duzelt=1">maşın məlumatında</a> yazılır.</p></div>', 4);
}

/* ---------- Servis kitabçası ---------- */
const SERVICE = ['oil', 'fix', 'part', 'tyre', 'care'];
function v_service(?array $c, bool $pub = false): void {
  if (!$c) { need_car('Servis kitabçası', 'Yağ, təmir və hissə qeydləri bir yerdə.'); return; }
  $rows = array_values(array_filter(q('SELECT * FROM expenses WHERE car_id=? ORDER BY day DESC, id DESC', [$c['id']])->fetchAll(), fn($r) => in_array($r['kind'], SERVICE, true)));
  $b = '<div class="w c">'; if (!$rows) $b .= '<div class="q">Hələ qeyd yoxdur.' . ($pub ? '' : ' Yağ dəyişmə, təmir və hissəni <a href="/xerc">xərc dəftərinə</a> yaz, burada görünəcək.') . '</div>';
  foreach ($rows as $r) $b .= '<div class="s"><span><b>' . ($r['kind'] === 'care' && $r['note'] !== '' ? h($r['note']) : KINDS[$r['kind']]) . '</b>' . ($r['kind'] !== 'care' && $r['note'] !== '' ? '<small>' . h($r['note']) . '</small>' : '') . '<small class="mut">' . date('d.m.Y', strtotime($r['day'])) . ($r['km'] ? ' · ' . num((int)$r['km']) . ' km' : '') . '</small></span>' . (!$pub && (int)$r['qepik'] ? '<b class="np">' . money((int)$r['qepik']) . '</b>' : '') . '</div>';
  $b .= '<p class="mut" style="margin-top:14px">Qeydləri maşının sahibi yazıb, UstaKod yoxlamayıb. Qəbzləri də istə.</p>';
  if ($pub) $b .= '<div class="np"><a class="btn k" href="/almadan?' . h(http_build_query(['marka' => $c['make'], 'model' => $c['model'], 'il' => $c['year']])) . '">Almadan əvvəl nəyə baxmalı?</a></div>';
  else {
    $b .= '<div class="np">' . ($rows ? '<button class="btn k" type="button" data-print>Çap et və ya PDF saxla</button>' : ''); $u = '/s/' . $c['pub'];
    if ($c['pub']) $b .= '<h2>Alıcı üçün link açıqdır</h2><p class="q sp" id="slink">' . h(cfg('url') . $u) . '</p><div class="row"><button class="btn" data-copy="slink" type="button">Kopyala</button>' . wa(car_name($c) . ', servis kitabçası:', $u) . '</div><form method="post" action="/servis/link"><button class="lnk" name="on" value="0">Linki bağla</button></form>';
    elseif ($rows) $b .= '<h2>Alıcıya göstər</h2><p>Link yaradanda onu bilən hər kəs marka, model, il, tarix, yürüş və qeydlərini görəcək. Qiymətlər görünmür. İstədiyin vaxt bağlaya bilərsən.</p><form method="post" action="/servis/link"><button class="btn" name="on" value="1">Link yarat</button></form>';
    $b .= '</div>';
  }
  page('Servis kitabçası', 'Servis kitabçası', car_name($c), $b . '</div>', $pub ? -1 : 4);
}

/* ---------- Hava ---------- */
// açar => [ad, en, uzunluq]
const CITY = ['baki'=>['Bakı',40.41,49.87],'sumqayit'=>['Sumqayıt',40.59,49.67],'gence'=>['Gəncə',40.68,46.36],'agdam'=>['Ağdam',39.99,46.93],'astara'=>['Astara',38.46,48.87],'berde'=>['Bərdə',40.37,47.13],'celilabad'=>['Cəlilabad',39.21,48.49],'daskesen'=>['Daşkəsən',40.52,46.08],'fuzuli'=>['Füzuli',39.60,47.14],'gedebey'=>['Gədəbəy',40.57,45.81],'goycay'=>['Göyçay',40.65,47.74],'xacmaz'=>['Xaçmaz',41.46,48.80],'xankendi'=>['Xankəndi',39.82,46.75],'imisli'=>['İmişli',39.87,48.06],'kelbecer'=>['Kəlbəcər',40.11,46.04],'lacin'=>['Laçın',39.64,46.55],'lenkeran'=>['Lənkəran',38.75,48.85],'lerik'=>['Lerik',38.77,48.41],'masalli'=>['Masallı',39.03,48.67],'mingecevir'=>['Mingəçevir',40.77,47.05],'naxcivan'=>['Naxçıvan',39.21,45.41],'qazax'=>['Qazax',41.09,45.37],'qebele'=>['Qəbələ',40.98,47.85],'quba'=>['Quba',41.36,48.51],'qusar'=>['Qusar',41.43,48.43],'salyan'=>['Salyan',39.59,48.98],'samaxi'=>['Şamaxı',40.63,48.64],'seki'=>['Şəki',41.19,47.17],'semkir'=>['Şəmkir',40.83,46.02],'sirvan'=>['Şirvan',39.93,48.92],'susa'=>['Şuşa',39.76,46.75],'tovuz'=>['Tovuz',40.99,45.63],'yevlax'=>['Yevlax',40.62,47.15],'zaqatala'=>['Zaqatala',41.63,46.64]];
/** 7 gün: [['d','min','max','rain','snow','gust','code'], …] və ya null. 6 saat yadda qalır, xidmətə yalnız şəhərin koordinatı gedir. */
function wx(string $city): ?array {
  [, $lat, $lon] = CITY[$city]; $key = substr(hash('sha256', "wx|$city|" . date('Y-m-d') . '|' . intdiv((int)date('G'), 6)), 0, 40);
  if ($v = q('SELECT v FROM cache WHERE k=?', [$key])->fetchColumn()) return json_decode($v, true);
  $c = curl_init("https://api.open-meteo.com/v1/forecast?latitude=$lat&longitude=$lon&timezone=Asia%2FBaku&forecast_days=7&daily=temperature_2m_min,temperature_2m_max,precipitation_sum,snowfall_sum,wind_gusts_10m_max,weather_code");
  curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 6, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS]); $w = wx_parse((string)curl_exec($c));
  if ($w) { q('DELETE FROM cache WHERE k=?', [$key]); q('INSERT IGNORE INTO cache (k,v,day) VALUES (?,?,?)', [$key, json_encode($w), date('Y-m-d')]); } return $w;
}
function wx_parse(string $j): ?array {
  $d = json_decode($j, true)['daily'] ?? null; if (!is_array($d['time'] ?? null) || count($d['time']) < 2) return null; $o = [];
  foreach ($d['time'] as $i => $t) { if (!is_numeric($d['temperature_2m_min'][$i] ?? null) || !is_numeric($d['temperature_2m_max'][$i] ?? null)) break; $o[] = ['d' => $t, 'min' => (float)$d['temperature_2m_min'][$i], 'max' => (float)$d['temperature_2m_max'][$i], 'rain' => (float)($d['precipitation_sum'][$i] ?? 0), 'snow' => (float)($d['snowfall_sum'][$i] ?? 0), 'gust' => (float)($d['wind_gusts_10m_max'][$i] ?? 0), 'code' => (int)($d['weather_code'][$i] ?? 0)]; }
  return count($o) > 1 ? $o : null;
}
function wx_word(int $c): string { return match (true) { $c === 0 => 'açıq hava', $c <= 2 => 'az buludlu', $c === 3 => 'buludlu', in_array($c, [45, 48], true) => 'duman', in_array($c, [56, 57, 66, 67], true) => 'donan yağış', $c >= 51 && $c <= 55 => 'çiskin', ($c >= 61 && $c <= 65) || ($c >= 80 && $c <= 82) => 'yağış', ($c >= 71 && $c <= 77) || $c === 85 || $c === 86 => 'qar', in_array($c, [96, 99], true) => 'ildırım və dolu', $c >= 95 => 'ildırım', default => 'dəyişkən hava' }; }
function deg(float $t): string { $r = (int)round($t); return $r > 0 ? "+$r" : (string)$r; }
function wx_line(array $x): string { return deg($x['min']) . '° ilə ' . deg($x['max']) . '° arası, ' . wx_word($x['code']); }
/** $w[0] bu gün, $w[1] sabah. Qaytarır: [[növ, neçə gün təkrarlanmasın, mətn], …] */
function wx_alerts(array $w): array {
  $t = $w[1]; $o = []; $snow = $t['snow'] >= 1; $ice = in_array($t['code'], [56, 57, 66, 67], true) || ($t['min'] <= 1 && ($t['rain'] >= .5 || $w[0]['rain'] >= .5)); $m = (int)substr($t['d'], 5, 2);
  if ($snow) $o[] = ['snow', 1, 'Qar gözlənilir. Yavaş get, məsafəni 3 dəfə artır, zənciri və ya qış təkərini hazırla.'];
  if ($ice) $o[] = ['ice', 1, 'Yol buz bağlaya bilər. Körpüdə və kölgədə sərt əyləc və kəskin sükan etmə.'];
  if ($t['min'] <= -5) $o[] = ['frost', 5, 'Şaxta var. Akkumulyatoru, antifrizi və donmayan şüşə mayesini yoxla.'];
  if (!$snow && $t['rain'] >= 15) $o[] = ['rain', 1, 'Güclü yağış gözlənilir. Silənləri və işıqları yoxla, su yığılan yerə girmə.'];
  if (in_array($t['code'], [96, 99], true)) $o[] = ['hail', 1, 'Dolu ola bilər. Maşını örtülü yerdə saxla.'];
  if ($t['gust'] >= 70) $o[] = ['wind', 2, 'Güclü külək: ' . (int)round($t['gust']) . ' km/saat. Ağacın və reklam lövhəsinin altında saxlama, qapını tutaraq aç.'];
  if (in_array($t['code'], [45, 48], true)) $o[] = ['fog', 2, 'Duman gözlənilir. Yaxın işığı yandır, sürəti azalt.'];
  if ($t['max'] >= 37) $o[] = ['heat', 7, 'Çox isti olacaq. Antifrizi və təkərlərin təzyiqini yoxla, maşında uşaq və heyvan saxlama.'];
  $avg = array_sum(array_map(fn($x) => ($x['min'] + $x['max']) / 2, $w)) / count($w);
  if (count($w) >= 6 && $avg <= 7 && in_array($m, [10, 11, 12, 1], true)) $o[] = ['winter', 180, 'Bu həftə orta temperatur 7 dərəcədən aşağıdır. Qış təkərinin vaxtıdır.'];
  if (count($w) >= 6 && $avg >= 12 && in_array($m, [3, 4, 5], true)) $o[] = ['summer', 180, 'Havalar isinib. Qış təkərini yay təkəri ilə dəyişmək olar.'];
  return $o;
}
/** Axşam göndəriləcək mətn; yeni xəbərdarlıq yoxdursa, null */
function wx_msg(array $me, array $w): ?array {
  $new = array_values(array_filter(wx_alerts($w), fn($a) => !q('SELECT 1 FROM sent WHERE car_id=? AND kind=? AND due>?', [$me['id'], "w-{$a[0]}", date('Y-m-d', strtotime("{$w[1]['d']} -{$a[1]} days"))])->fetchColumn()));
  return $new ? ['text' => 'Sabah, ' . CITY[$me['city']][0] . ': ' . wx_line($w[1]) . ".\n\n" . implode("\n", array_map(fn($a) => "• {$a[2]}", $new)), 'kinds' => array_map(fn($a) => "w-{$a[0]}", $new), 'day' => $w[1]['d']] : null;
}
function wx_box(array $me): string {
  $o = '<option value="">Seçilməyib</option>'; foreach (CITY as $k => [$n]) $o .= "<option value=\"$k\"" . ($k === $me['city'] ? ' selected' : '') . ">$n</option>";
  $b = '<h2 id="hava">Hava xəbərdarlığı</h2><p>Qar, buz, şaxta, güclü külək, yağış, dolu, duman və ya istidən əvvəlki axşam yazırıq. Adi havada narahat etmirik.</p>';
  if ($me['city'] && isset(CITY[$me['city']])) { $w = wx($me['city']); $b .= '<div class="q"><b>Sabah, ' . CITY[$me['city']][0] . ':</b> ' . ($w ? wx_line($w[1]) . '.' . (($a = wx_alerts($w)) ? lis(array_column($a, 2), 'ul') : ' Xəbərdarlıq yoxdur.') : 'proqnoz indi açılmır, bir azdan yenidən bax.') . '</div>'; }
  return $b . '<form method="post" action="/masinim/hava"><label for="w-city">Şəhər</label><select id="w-city" name="city">' . $o . '</select><button class="btn">Yadda saxla</button></form><p class="mut" style="margin-top:8px">Proqnoz: <a href="https://open-meteo.com/" rel="noopener noreferrer">Open-Meteo.com</a></p>';
}

/* ---------- Bildirişləri göndərmək (cron) ---------- */
function owners(string $and = ''): array { return q("SELECT * FROM cars WHERE owner IS NULL AND (chat_id IS NOT NULL OR id IN (SELECT car_id FROM push)) $and")->fetchAll(); }
function notify(array $me, string $msg, string $url = '/masinim'): bool {
  q('UPDATE cars SET last_msg=? WHERE id=?', [mb_substr($msg, 0, 500), $me['id']]);
  $ok = $me['chat_id'] && (tg('sendMessage', ['chat_id' => $me['chat_id'], 'text' => "$msg\n\n" . cfg('url') . $url])['ok'] ?? false); return push_send((int)$me['id']) || $ok;
}
function run_reminders(string $today, ?callable $send = null): array {
  $send ??= 'notify'; $n = $fail = 0;
  foreach (owners() as $me) {
    $new = []; foreach (cars($me) as $c) foreach (array_merge(due($c, $today), due_rems(rems((int)$c['id']), $c, $today)) as $d) if (!q('SELECT 1 FROM sent WHERE car_id=? AND kind=? AND due=? AND step=?', [$c['id'], $d[0], $d[1], $d[2]])->fetchColumn()) $new[] = [$c['id'], ...$d];
    if (!$new) continue; if (!$send($me, implode("\n", array_column($new, 4)))) { $fail++; continue; }
    foreach ($new as $d) q('INSERT IGNORE INTO sent (car_id,kind,due,step) VALUES (?,?,?,?)', array_slice($d, 0, 4)); $n++;
  }
  return [$n, $fail];
}
function run_weather(?callable $send = null, ?callable $get = null): array {
  $send ??= 'notify'; $get ??= 'wx'; $n = $fail = 0; $w = [];
  foreach (owners('AND city IS NOT NULL') as $me) {
    if (!isset(CITY[$me['city']])) continue; if (!array_key_exists($me['city'], $w)) $w[$me['city']] = $get($me['city']);
    if (!$w[$me['city']]) { $fail++; continue; } if (!($m = wx_msg($me, $w[$me['city']]))) continue;
    if (!$send($me, $m['text'], '/masinim#hava')) { $fail++; continue; } foreach ($m['kinds'] as $k) q('INSERT IGNORE INTO sent (car_id,kind,due,step) VALUES (?,?,?,0)', [$me['id'], $k, $m['day']]); $n++;
  }
  return [$n, $fail];
}

/* ---------- Bir neçə maşın ---------- */
function car_delete(array $c): bool { // true: axırıncı maşın idi
  $me = me(); foreach (['sent', 'expenses', 'reminders'] as $t) q("DELETE FROM $t WHERE car_id=?", [$c['id']]);
  if ((int)$c['id'] !== (int)$me['id']) { q('DELETE FROM cars WHERE id=?', [$c['id']]); return false; }
  $next = q('SELECT id FROM cars WHERE owner=? ORDER BY id', [$me['id']])->fetchColumn(); q('DELETE FROM cars WHERE id=?', [$me['id']]);
  if (!$next) { q('DELETE FROM push WHERE car_id=?', [$me['id']]); return true; }
  // Giriş, Telegram və bildirişlər növbəti maşına keçir
  q('UPDATE cars SET token=?,tg_code=?,chat_id=?,last_msg=?,city=?,owner=NULL WHERE id=?', [$me['token'], $me['tg_code'], $me['chat_id'], $me['last_msg'], $me['city'], $next]);
  q('UPDATE cars SET owner=? WHERE owner=?', [$next, $me['id']]); q('UPDATE push SET car_id=? WHERE car_id=?', [$next, $me['id']]); return false;
}
function car_switch(array $c): string {
  $all = cars(me()); $b = ''; if (count($all) > 1) { $b = '<form method="post" action="/masinim/sec" class="chips sw">'; foreach ($all as $x) $b .= '<button name="id" value="' . $x['id'] . '"' . ($x['id'] === $c['id'] ? ' aria-pressed="true"' : '') . '>' . h("{$x['make']} {$x['model']}") . '</button>'; $b .= '</form>'; } return $b;
}

/* ---------- Yolda qaldım ---------- */
const ROAD = [
  ['qeza', 'Qəza oldu', ['Dayan, qəza işığını yandır, mühərriki söndür.', 'Xəsarət varsa, dərhal 112-yə zəng et. Yaralını yerindən tərpətmə, yanğın təhlükəsi istisnadır.', 'Yolda ehtiyatlı ol, qəza nişanını maşından ən azı 30 metr arxada qoy.', 'Hər iki maşının, nömrələrin və yolun şəklini çək.', 'O biri sürücünün adını, telefonunu və sığortasını yaz.', 'Polisi çağır, maşının yerini dəyişmək olub-olmadığını ondan soruş.', 'Sığorta şirkətinə həmin gün xəbər ver.']],
  ['yangin', 'Tüstü və ya yanğın', ['Yolun kənarında dayan, mühərriki söndür.', 'Hamını çıxar və ən azı 30 metr uzaqlaş.', '112-yə zəng et.', 'Alov kapotun altındadırsa, kapotu açma: hava alovu gücləndirir.', 'Balonu yalnız alov çox kiçikdirsə və arxanda çıxış yolu varsa, işlət.']],
  ['qizdi', 'Mühərrik qızdı', ['Təhlükəsiz yerdə dayan və mühərriki söndür.', 'Radiatorun və çənin qapağını açma, qaynar maye yandırar.', 'Ən azı 30 dəqiqə gözlə.', 'Tam soyuyandan sonra çəndə mayeyə bax. Azdırsa, antifriz və ya təmiz su əlavə et.', 'Altından maye axırsa və ya yenə qızırsa, sürmə, evakuator çağır.']],
  ['ise-dusmur', 'İşə düşmür', ['Selektoru P və ya N-ə, mexaniki qutuda muftaya basıb yoxla.', 'Panel işıqları zəifdirsə, akkumulyator boşalıb, aşağıdakı bölməyə bax.', 'Panel normaldırsa, ehtiyat açarla yoxla, yanacağa bax.', 'Starteri dalbadal 10 saniyədən çox işlətmə.', 'Benzin iyi gəlirsə, işə salma.']],
  ['akkumulyator', 'Akkumulyator boşalıb (başqa maşından işə salmaq)', ['Hər iki maşını söndür, maşınlar bir-birinə toxunmasın. Akkumulyator donub, şişib və ya axıbsa, etmə.', 'Qırmızı naqil: əvvəl boş akkumulyatorun (+), sonra dolu akkumulyatorun (+) ucuna.', 'Qara naqil: əvvəl dolu akkumulyatorun (−) ucuna, sonra işə düşməyən maşının mühərrikində boyasız metala. Boş akkumulyatorun (−) ucuna yox.', 'Dolu maşını işə sal, 3-5 dəqiqə gözlə, sonra o birini işə sal.', 'Naqilləri tərs ardıcıllıqla çıxar.', 'Hibriddə və elektromobildə yalnız kitabçada yazılan kimi et.']],
  ['teker', 'Təkər partlayıb', ['Sərt əyləc etmə, sükanı möhkəm tut, yavaş-yavaş kənara çıx.', 'Düz və bərk yerdə dayan, əl əyləcini çək, P-yə və ya birinci sürətə qoy.', 'Boltları maşın yerdə ikən bir az boşalt.', 'Domkratı kitabçadakı yerə qoy. Domkratda duran maşının altına girmə.', 'Ehtiyat təkəri tax, boltları çarpaz sıxıb maşını endir, sonra tam bərkit.', 'Nazik ehtiyat təkərlə 80 km/saatdan sürətli getmə.', 'Yolun kənarı təhlükəlidirsə, özün dəyişmə, kömək çağır.']],
  ['eylec', 'Əyləc tutmur (gedişdə)', ['Pedalı tez-tez və möhkəm bas.', 'Qazı burax, ardıcıl aşağı sürətə keç.', 'Əl əyləcini yavaş-yavaş çək, birdən çəkmə.', 'Qəza işığını yandır, siqnal ver, yoxuşa və ya boş yerə yönəl.', 'Mühərriki söndürmə, sükan ağırlaşar.', 'Dayanandan sonra sürmə, evakuator çağır.']],
  ['batib', 'Qarda və ya palçıqda qalıb', ['Təkəri boşuna fırlatma, daha da batar.', 'Egzoz borusunun ağzını qardan təmizlə, tüstü salona girə bilər.', 'Təkərlərin qarşısını təmizlə, altına qum, budaq və ya xalça qoy.', 'Sükanı düz tut, az qazla irəli-geri yellə.', 'Çıxmırsa, yanacağa qənaət et və kömək çağır.']],
  ['su', 'Dərin suya düşüb', ['Maşın suda sönübsə, yenidən işə salma, mühərrik sına bilər.', 'Su qalxırsa, dərhal çıx. Qapı açılmırsa, pəncərədən çıx.', 'Akan suya girmə.', 'Quru yerə çəkdir və ustaya göstər.']],
  ['yanacaq', 'Yanacaq bitib', ['Qəza işığını yandır, maşını yoldan kənara çək.', 'Yaxın yanacaqdoldurma məntəqəsindən yalnız xüsusi kanistrdə yanacaq gətir.', 'Dizeldə sistemə hava düşə bilər, dərhal işə düşməsə, ustanı çağır.', 'Elektromobili adi trosla çəkmə, evakuator çağır.']],
  ['acar', 'Açar içəridə qalıb', ['İçəridə uşaq və ya heyvan varsa, 112-yə zəng et.', 'Bütün qapıları və baqajı yoxla.', 'Ehtiyat açarı gətizdir və ya istehsalçının telefon tətbiqindən aç.', 'Şüşəni sındırma, açar ustası çağır.']],
];
function v_road(): void {
  $b = '<div class="w c"><a class="btn sos" href="tel:112">112-yə zəng et</a><p class="mut" style="margin-top:8px">Xəsarət, yanğın və ya təhlükə varsa.</p><div id="loc" data-text="Yolda qalmışam, kömək lazımdır."><button class="btn k" type="button">Yerimi göndər</button><p role="status" class="mut"></p><div hidden><p class="q" id="loc-t"></p><div class="row"><a class="btn k" data-wa rel="noopener" href="#">WhatsApp</a><a class="btn" data-sms href="#">SMS</a></div><button class="btn" type="button" data-copy="loc-t">Kopyala</button></div></div><h2>Əvvəl bunu et</h2><ol><li>Qəza işığını yandır, yoldan kənara çıx</li><li>Sərnişinlər maşından yola tərəf yox, kənara tərəf düşsün</li><li>Qəza nişanını ən azı 30 metr arxada qoy</li></ol><h2>Nə baş verib?</h2>';
  foreach (ROAD as [$id, $t, $s]) $b .= "<details id=\"$id\"><summary><span><b>$t</b></span></summary>" . lis($s, 'ol') . '<div style="height:12px"></div></details>';
  page('Yolda qaldım: nə etməli', 'Yolda qaldım', 'Sakit ol, addım-addım get.', $b . '<div class="row"><a class="btn" href="/lampa">Lampa yanır</a><a class="btn" href="/analiz">Analiz et</a></div><p class="mut" style="margin-top:14px">Yerin bizə göndərilmir, yalnız sənin göndərdiyin adama gedir. Bu səhifə bir dəfə açılandan sonra internetsiz də işləyir.</p></div>');
}
function v_park(): void {
  page('Maşını harada saxladım?', 'Harada saxladım?', 'Maşının yerini telefonda yadda saxla.', '<div class="w c" id="park"><div data-off><label for="p-note">Qeyd (istəyə bağlı)</label><input id="p-note" maxlength="80" placeholder="-2 mərtəbə, B14"><button class="btn k" type="button" data-save>Buranı yadda saxla</button></div><div data-on hidden><div class="q"><b>Maşın buradadır</b><br><span data-info></span></div><a class="btn k" rel="noopener" data-go href="#">Yolu göstər</a><button class="btn" type="button" data-del>Tapdım, sil</button></div><p role="status" class="mut" style="margin-top:10px"></p><p class="mut">Yer yalnız bu telefonda qalır, bizə göndərilmir. Yeraltı dayanacaqda GPS zəif olur, mərtəbəni qeyddə yaz.</p></div>');
}
function v_offline(): void { page('İnternet yoxdur', 'İnternet yoxdur', '', '<div class="w c"><div class="q">Bu səhifə telefonda yoxdur. İnternet qayıdanda yenidən aç.</div><h2>İnternetsiz açılanlar</h2><a class="btn sos" href="/yolda">Yolda qaldım</a><div class="row"><a class="btn" href="/lampa">Lampalar</a><a class="btn" href="/elamet">Əlamətlər</a></div><p class="mut" style="margin-top:14px">Təhlükəli lampa və əlamətlərin, bir də əvvəl açdığın kodların izahı telefonda qalır.</p></div>'); }
function offline_list(): array {
  $v = filemtime(PUB . '/style.css') . filemtime(PUB . '/app.js'); $u = ['/', '/yolda', '/surus', '/surus.js?' . filemtime(PUB . '/surus.js'), '/leaflet.js', '/leaflet.css', '/park', '/lampa', '/elamet', '/offline', "/style.css?$v", "/app.js?$v", '/icon-192.png'];
  foreach ([lamps(), symptoms()] as $s) foreach ($s as $x) if ($x['level'] === 'r') $u[] = $x['url']; return $u;
}
