<?php // Analiz, almadan əvvəl yoxlama, gömrük kalkulyatoru, xərc dəftəri
declare(strict_types=1);

/* ---------- Ümumi ---------- */
function wa(string $text, string $url): string { return '<a class="btn k" rel="noopener" href="https://wa.me/?text=' . rawurlencode(rtrim($text) . "\n" . cfg('url') . $url) . '">WhatsApp-da paylaş</a>'; }
function gets(string $k, int $n = 40): string { return is_string($_GET[$k] ?? null) ? mb_substr(trim(mb_scrub($_GET[$k])), 0, $n) : ''; }
function brand_slug(string $make): ?string {
  $f = fn($x) => plain(strtr(trim($x), ['Š' => 's', 'š' => 's'])); $m = $f($make); $m = ['vw' => 'volkswagen', 'mercedes' => 'mercedes-benz', 'mersedes' => 'mercedes-benz', 'vaz' => 'lada', 'hundai' => 'hyundai', 'bmv' => 'bmw'][$m] ?? $m;
  foreach (VIN_BRAND as $s => $names) foreach ($names as $n) if ($f($n) === $m) return $s; return null;
}
function year_ok(string $y): bool { return ctype_digit($y) && $y >= 1950 && $y <= (int)date('Y') + 1; }
function car_name(array $c): string { return trim(implode(' ', array_filter([$c['make'], $c['model'], $c['year']]))); }
/** VIN-dən marka, model, il. Səhvdə mətn qaytarır. */
function vin_car(string $raw): array|string {
  $v = vin_clean($raw); if ($e = vin_error($v)) return $e;
  $api = vin_fetch($v); $i = vin_info($v, $api, (int)date('Y') + 1);
  return ['make' => (string)$i['make'], 'model' => $i['known'] ? (string)$i['model'] : '', 'year' => $i['sure'] ? (string)$i['year'] : '', 'info' => $i];
}
function car_fields(array $v, array $err = [], bool $km = true): string {
  $o = ''; foreach (VIN_BRAND as $n) foreach ($n as $x) $o .= '<option value="' . h($x) . '">';
  $f = fn($n, $l, $x) => "<div><label for=\"c-$n\">$l</label><input id=\"c-$n\" name=\"$n\" value=\"" . h((string)($v[$n] ?? '')) . "\" $x>" . (isset($err[$n]) ? '<p class="err" role="alert">' . h($err[$n]) . '</p>' : '') . '</div>';
  return '<div class="two">' . $f('make', 'Marka', 'maxlength="40" list="mk" placeholder="Chevrolet"') . $f('model', 'Model', 'maxlength="40" placeholder="Malibu"') . $f('year', 'Buraxılış ili', 'inputmode="numeric" maxlength="4" placeholder="2018"') . ($km ? $f('km', 'Yürüş, km', 'inputmode="numeric" maxlength="9"') : '') . "</div><datalist id=\"mk\">$o</datalist>";
}

/* ---------- 1. Maşını analiz et ---------- */
function codes_in(string $s): array {
  $r = []; foreach (preg_split('/[^a-z0-9]+/i', preg_replace('/\b([pbcu])[\s-]+(?=[0-3][0-9a-f]{3}\b)/i', '$1', $s)) as $w) if ($c = code_in($w)) $r[$c] = $c;
  return array_slice(array_values($r), 0, 12);
}
function combos(): array {
  static $o; if ($o !== null) return $o; $o = [];
  foreach (rows('combos.txt') as $l) { [$c, $lv, $t, $d, $do] = explode('|', $l); $o[] = ['if' => array_map(fn($g) => explode(',', $g), explode(' + ', $c)), 'level' => $lv, 'title' => $t, 'text' => $d, 'do' => explode(';', $do)]; }
  return $o;
}
/** Səbəbin təxmini xərci: 0 özün baxa bilərsən, 1 ucuz, 2 orta, 3 baha. Yalnız sıralama üçündür. */
function cost_rank(string $s): int {
  $p = plain($s); foreach ([3 => 'blok|qutu|katalizator|turbo|kompressiya|zencir|piston|muherrikin ozu|generator|kompressor|radiator|basliq|traction|yuksek gerginlik', 0 => 'qapaq|qapag|klemma|fis|naqil|qoruyucu|predoxranitel|seviyye|maye az|yag az|filtr|slanq|boru|batareya bos|akkumulyator bos|tezyiqi az|bosdur', 1 => 'sam|rele|temiz|cirklen|sizma|lampa|keme|balans|kunde'] as $r => $re) if (preg_match("/$re/", $p)) return $r;
  return 2;
}
/** @param string[] $codes @param string[] $ids lampa və əlamət açarları */
function analyze(array $codes, array $lamps, array $syms, ?string $brand = null): array {
  $items = $many = $none = [];
  foreach ($codes as $c) { $x = codes()[$c] ?? ($brand ? brands()[$brand]['codes'][$c] ?? null : null); if ($x) $items[$c] = $x; elseif (brand_codes($c)) $many[] = $c; else $none[] = $c; }
  foreach ($lamps as $l) if (isset(lamps()[$l])) $items[$l] = lamps()[$l];
  foreach ($syms as $s) if (isset(symptoms()[$s])) $items[$s] = symptoms()[$s];
  $keys = array_merge(array_keys($items), $many, $none); $hits = [];
  foreach (combos() as $r) {
    $used = []; foreach ($r['if'] as $g) { $m = array_filter($keys, fn($k) => (bool)array_filter($g, fn($p) => str_ends_with($p, '*') ? str_starts_with((string)$k, substr($p, 0, -1)) : $p === $k)); if (!$m) continue 2; $used[] = array_values($m); }
    // hər qrupa ayrı seçim lazımdır: bir lampa iki şərti təkbaşına ödəmir
    $all = array_unique(array_merge(...$used)); if (count($all) < count($used)) continue;
    $hits[] = $r + ['used' => array_values($all)];
  }
  usort($hits, fn($a, $b) => [$b['level'] === 'r', count($b['used'])] <=> [$a['level'] === 'r', count($a['used'])]); $hits = array_slice($hits, 0, 3);
  $lv = 'i'; foreach (array_merge(array_column($items, 'level'), array_column($hits, 'level')) as $l) if (strpos('igyr', $l) > strpos('igyr', $lv)) $lv = $l;
  if ($lv === 'i' && ($many || $none)) $lv = 'y';
  $why = []; foreach ($items as $x) foreach ($x['why'] as $w) { $k = plain($w); $why[$k] ??= ['t' => $w, 'n' => 0]; $why[$k]['n']++; }
  $why = array_values($why); usort($why, fn($a, $b) => [$b['n'], cost_rank($a['t'])] <=> [$a['n'], cost_rank($b['t'])]); $why = array_slice($why, 0, 8); usort($why, fn($a, $b) => cost_rank($a['t']) <=> cost_rank($b['t']));
  return ['level' => $lv, 'items' => $items, 'many' => $many, 'none' => $none, 'hits' => $hits, 'why' => $why];
}
function label(array $x): string { return preg_match('~^/(kod|marka)~', $x['url']) ? $x['id'] . ' (' . $x['title'] . ')' : $x['title']; }
function analyze_url(array $v, array $codes, array $lamps, array $syms): string {
  return '/analiz?' . http_build_query(array_filter(['k' => implode(',', $codes), 'l' => implode(',', $lamps), 'e' => implode(',', $syms), 'marka' => $v['make'] ?? '', 'model' => $v['model'] ?? '', 'il' => $v['year'] ?? '', 'km' => $v['km'] ?? ''], fn($x) => $x !== ''));
}
function analyze_post(): void {
  $s = fn($k, $n) => is_string($_POST[$k] ?? null) ? mb_substr(trim(mb_scrub($_POST[$k])), 0, $n) : ''; $a = fn($k, $set) => array_values(array_filter(array_slice(is_array($_POST[$k] ?? null) ? $_POST[$k] : [], 0, 20), fn($x) => is_string($x) && isset($set[$x])));
  $v = ['codes' => $s('codes', 200), 'vin' => $s('vin', 60), 'make' => $s('make', 40), 'model' => $s('model', 40), 'year' => $s('year', 4), 'km' => preg_replace('/\s+/', '', $s('km', 12))]; $l = $a('l', lamps()); $e = $a('e', symptoms()); $c = codes_in($v['codes']); $err = [];
  if ($v['codes'] !== '' && !$c) $err['codes'] = 'Kodu tanımadıq. Nümunə: P0300 P0171';
  if ($v['year'] !== '' && !year_ok($v['year'])) $err['year'] = 'İli 4 rəqəmlə yaz.';
  if ($v['km'] !== '' && (!ctype_digit($v['km']) || (int)$v['km'] > 2000000)) $err['km'] = 'Yalnız rəqəm yaz.';
  if (!$err && !$c && !$l && !$e) $err['top'] = 'Ən azı bir kod, lampa və ya əlamət seç.';
  if (!$err && $v['vin'] !== '') { $r = vin_car($v['vin']); if (is_string($r)) $err['vin'] = $r; else foreach (['make', 'model', 'year'] as $k) if ($r[$k] !== '') $v[$k] = $r[$k]; }
  if ($err) { http_response_code(422); v_analyze_form($v, $l, $e, $err); return; }
  go(analyze_url($v, $c, $l, $e)); // VIN ünvana düşmür
}
function v_analyze(): void {
  $list = fn($k, $set) => array_values(array_unique(array_filter(array_slice(explode(',', gets($k, 900)), 0, 20), fn($x) => isset($set[$x]))));
  $c = codes_in(str_replace(',', ' ', gets('k', 200))); $l = $list('l', lamps()); $e = $list('e', symptoms());
  $v = ['make' => gets('marka'), 'model' => gets('model'), 'year' => year_ok(gets('il', 4)) ? gets('il', 4) : '', 'km' => ctype_digit(gets('km', 9)) ? gets('km', 9) : '', 'codes' => implode(' ', $c)];
  if ((!$c && !$l && !$e) || isset($_GET['duzelt'])) {
    if ($v['make'] === '' && ($m = car())) { header('Cache-Control: no-store'); $v = ['make' => $m['make'], 'model' => $m['model'], 'year' => (string)$m['year'], 'km' => (string)km_now($m, date('Y-m-d'))] + $v; }
    v_analyze_form($v, $l, $e); return;
  }
  $r = analyze($c, $l, $e, brand_slug($v['make'])); $L = LEVEL[$r['level']]; $red = $r['level'] === 'r'; $url = analyze_url($v, $c, $l, $e);
  $by = array_filter($r['items'], fn($x) => $x['level'] === $r['level']); $why = $by ? implode(', ', array_map(fn($x) => $x['title'], array_slice($by, 0, 3))) : ($r['hits'][0]['title'] ?? '');
  $b = '<div class="st ' . $L[0] . '"><div class="w">' . icon('sym', 30) . '<div>' . $L[1] . '<small>' . $L[2] . ($why ? '. ' . h($red ? "Səbəb: $why" : $why) : '') . '</small></div></div></div><div class="w c">';
  if (isset($r['items']['check-engine']) || preg_grep('/^P030/', $c)) $b .= '<div class="q sp"><b>Check engine yanıb-sönür?</b> Belədirsə, sürmə, mühərriki söndür.</div>';
  if ($red) foreach ($r['items'] as $x) if ($x['level'] === 'r') $b .= '<h2>İndi nə et: ' . h($x['title']) . '</h2>' . lis($x['do'], 'ol');
  if ($r['hits']) { $b .= '<h2>Bunlar birlikdə nəyə işarə edir?</h2>'; foreach ($r['hits'] as $x) $b .= '<div class="box"><b>' . h($x['title']) . '</b><p>' . h($x['text']) . '</p>' . lis($x['do'], 'ol') . '<p class="mut">Uyğun gələn: ' . h(implode(', ', array_map(fn($k) => isset($r['items'][$k]) && !isset(codes()[$k]) ? $r['items'][$k]['title'] : $k, $x['used']))) . '</p></div>'; }
  elseif (count($r['items']) > 1) $b .= '<h2>Ortaq səbəb</h2><p>Bu birləşmə üçün hazır qaydamız yoxdur. Problemlər ayrı-ayrı ola bilər, aşağıdakı sıra ilə yoxlat.</p>';
  if ($r['why']) { $b .= '<h2>Mümkün səbəblər, sadədən bahalıya</h2><ol>'; foreach ($r['why'] as $w) $b .= '<li>' . h($w['t']) . ($w['n'] > 1 ? ' <b>(' . $w['n'] . ' əlamətə uyğundur)</b>' : '') . '</li>'; $b .= '</ol><p class="mut">Sıra təxminidir. Hissəni yoxlatmadan dəyişdirmə.</p>'; }
  if (!$c) $b .= '<div class="q sp"><b>Kodu oxutdur, cavab dəqiqləşəcək.</b> Ustada və ya diaqnostika məntəqəsində cihazla oxudulur.</div>';
  $b .= '<h2>Seçdiklərin</h2>' . implode('', array_map('item', $r['items']));
  foreach ($r['many'] as $k) $b .= "<a class=\"s\" href=\"/kod/$k\"><span><b>$k</b> mənası markadan asılıdır<small class=\"mut\">Markanı seç</small></span></a>";
  foreach ($r['none'] as $k) $b .= "<div class=\"s\"><span><b>$k</b> bazamızda yoxdur<small class=\"mut\">Ustaya maşının markası ilə birlikdə de</small></span></div>";
  $tip = array_filter([car_name($v) . ($v['km'] !== '' ? (car_name($v) ? ', ' : '') . num((int)$v['km']) . ' km' : '')]);
  $g = ['Kodlar' => $c, 'Lampalar' => array_map(fn($k) => lamps()[$k]['title'], $l), 'Əlamətlər' => array_map(fn($k) => symptoms()[$k]['title'], $e)]; foreach ($g as $t => $x) if ($x) $tip[] = "$t: " . implode(', ', $x);
  if ($r['hits']) $tip[] = 'Yoxlamağı xahiş edirəm: ' . $r['hits'][0]['title'];
  $b .= '<h2>Ustaya belə de</h2><div class="q pre" id="tip">' . h(implode("\n", $tip)) . '</div><div class="row"><button class="btn" data-copy="tip" type="button">Kopyala</button>' . wa(implode("\n", $tip), $url) . '</div>';
  if ($v['make'] !== '' && $v['model'] !== '' && $v['year'] !== '') { $h = past($v); if (!empty($h['r'])) $b .= '<details><summary><span><b>' . h(car_name($v)) . ': geri çağırışlar</b></span><i>' . count($h['r']) . '</i></summary>' . vin_past($h, car_name($v)) . '</details>'; }
  $b .= '<a class="btn" href="' . h($url) . '&amp;duzelt=1">Seçimi dəyiş</a><p class="mut" style="margin-top:14px">Bu, ehtimaldır, diaqnoz deyil. Son sözü usta deyir.</p></div>';
  page('Maşının analizi', car_name($v) ?: 'Analizin nəticəsi', $red ? 'Təhlükəli əlamət var.' : 'Sadədən başla, hissəni yoxlatmadan dəyişmə.', $b);
}
function past(array $v): array { return allow(200) ? vin_history($v['make'], $v['model'], (int)$v['year']) : ['r' => null, 'c' => null]; }
function v_analyze_form(array $v, array $l, array $e, array $err = []): void {
  $b = '<div class="w c">' . (isset($err['top']) ? '<p class="err" role="alert">' . h($err['top']) . '</p>' : '') . '<form method="post" action="/analiz"><p class="mut">Bildiklərini seç. Ən azı biri bəsdir, kod məcburi deyil.</p>';
  $chk = fn($n, $x, $on, $in) => "<label class=\"$in\"><input type=\"checkbox\" name=\"{$n}[]\" value=\"{$x['id']}\"" . ($on ? ' checked' : '') . '>';
  $det = function ($t, $body, $n) { return '<details class="pick"' . ($n ? ' open' : '') . "><summary><span><b>$t</b></span><i>" . ($n ? "$n seçilib" : '') . "</i></summary>$body</details>"; };
  $b .= '<h2>1. Yanan lampalar</h2>'; $all = array_filter(lamps(), fn($x) => $x['level'] !== 'i'); uasort($all, fn($a, $z) => strpos('ryg', $a['level']) <=> strpos('ryg', $z['level']));
  foreach (['red' => 'Qırmızı lampalar', 'amber' => 'Sarı lampalar', 'green' => 'Başqa rənglər'] as $col => $t) { $h = ''; $n = 0; foreach ($all as $x) if ($x['color'] === $col || ($col === 'green' && $x['color'] === 'blue')) { $on = in_array($x['id'], $l, true); $n += $on; $h .= $chk('l', $x, $on, "l {$x['color']}") . icon($x['icon'], 30) . '<span>' . h($x['title']) . '</span></label>'; } if ($h) $b .= $det($t, "<div class=\"g\">$h</div>", $n); }
  $b .= '<h2>2. Əlamətlər</h2>'; $gr = []; foreach (symptoms() as $x) $gr[$x['group']][] = $x;
  foreach ($gr as $t => $xs) { $h = ''; $n = 0; foreach ($xs as $x) { $on = in_array($x['id'], $e, true); $n += $on; $h .= $chk('e', $x, $on, 'ck') . '<span>' . h($x['title']) . '</span></label>'; } $b .= $det(h($t), $h, $n); }
  $b .= '<h2>3. Xəta kodları (varsa)</h2><input name="codes" id="codes" aria-label="Xəta kodları" value="' . h($v['codes'] ?? '') . '" maxlength="200" autocapitalize="characters" autocomplete="off" spellcheck="false" placeholder="P0300 P0171">' . (isset($err['codes']) ? '<p class="err" role="alert">' . h($err['codes']) . '</p>' : '<p class="mut">Bir neçəsini boşluqla ayır.</p>');
  $b .= '<h2>4. Maşın (istəyə bağlı)</h2>' . car_fields($v, $err) . '<label for="a-vin">və ya VIN kod</label><input id="a-vin" name="vin" maxlength="30" value="' . h($v['vin'] ?? '') . '" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="17 simvol">' . (isset($err['vin']) ? '<p class="err" role="alert">' . h($err['vin']) . '</p>' : '') . '<button class="btn k">Analiz et</button></form></div>';
  page('Maşını analiz et: lampa, əlamət və xəta kodu', 'Maşını analiz et', 'Lampa, əlamət və ya kodu seç, nəyi əvvəl yoxlamağı deyək.', $b);
}

/* ---------- 2. Almadan əvvəl yoxla ---------- */
const BUY = [
  'Sənədlər' => ['Texpasportdakı VIN, ön şüşədəki və kuzovdakı VIN ilə eynidir', 'VIN-in ətrafında qaynaq, cızıq və ya təzə boya yoxdur', 'Satan sənəddəki sahibdir və ya etibarnaməsi var', 'Girov, həbs və ya qadağa olmadığı rəsmi yoxlanıb', 'Servis kitabçası və ya təmir qəbzləri var'],
  'Kuzov' => ['Gündüz və quru havada baxırsan, yaş kuzov qüsuru gizlədir', 'Panellərin arasındakı boşluqlar iki tərəfdə eynidir', 'Boyanın rəngi hər yerdə eynidir, cihazla ölçülüb', 'Baqajın döşəməsinin altında əzik və qaynaq izi yoxdur', 'Şüşələrin və fənərlərin istehsal ili maşının ilinə uyğundur', 'Astanada, arkalarda və altda çürük yoxdur'],
  'Mühərrik (soyuq halda)' => ['Maşın sən gələndə soyuqdur. Qabaqcadan qızdırılıbsa, səbəbini soruş', 'İşə düşəndə tıqqıltı və zəncir səsi yoxdur', 'Göyümtül və ya qalın ağ tüstü çıxmır', 'Yağda və yağ qapağının altında ağ köpük yoxdur', 'Antifriz təmizdir, üzündə yağ yoxdur', 'Altında yağ və maye izi yoxdur'],
  'Elektronika' => ['Açarı çevirəndə Check engine, ABS və airbag lampaları yanır, sonra sönür', 'Cihazla bütün blokların kodları oxunub', 'Kodlar bu yaxınlarda silinməyib', 'Kondisioner, soba, şüşələr, kamera və oturacaqlar işləyir'],
  'Yolda' => ['Sürət qutusu təkan vermir, sürüşmür, geri rahat gedir', 'Düz yolda yana çəkmir', 'Əyləcdə titrəmir və yana getmir', 'Çalada tıqqıltı, sürətdə uğultu yoxdur', '20 dəqiqə sürüşdən sonra temperatur normaldır'],
  'Yürüş və su' => ['Yürüş servis qeydlərinə və baxış kağızlarına uyğundur', 'Sükan, pedallar və oturacaq yürüşə uyğun köhnəlib', 'Xalçanın altında rütubət, palçıq və pas yoxdur', 'Kəmərləri axıra qədər çəkəndə su ləkəsi görünmür'],
];
const BUY_TIP = ['Mühərrik' => 'Soyuq işə sal, səsə qulaq as, yağa və tüstüyə bax. Kodları oxutdur.', 'Elektrik sistemi' => 'Bütün düymələri yoxla, akkumulyatoru və generatoru ölçdür.', 'Sürət qutusu və transmissiya' => 'Soyuq və isti halda sür. Təkan və gecikmə olmamalıdır. Yağının nə vaxt dəyişildiyini soruş.', 'Əyləc' => 'Sərt əyləc sına, titrəmə və yana çəkməyə bax.', 'Sükan' => 'Yerində və sürətdə sükanı fırlat. Ağırlaşma və boşluq olmamalıdır.', 'Yanacaq sistemi' => 'Benzin iyi, gec işə düşmə və qazda ləngimə varmı, bax.', 'Sürət idarəsi' => 'Qaz verəndə ləngimə və gücün birdən itməsi varmı, yolda yoxla.', 'Airbag' => 'Lampanın açar çevriləndə yanıb-söndüyünə bax, blokun kodlarını oxutdur.', 'Asqı' => 'Çalalı yolda sür, altına qaldırıcıda bax.', 'Toqquşma sistemi' => 'Köməkçi sistemlərin xəbərdarlıq verib-vermədiyinə bax.', 'İşıqlar' => 'Bütün işıqları tək-tək yandır.', 'Kuzov' => 'Çürüyə, su izinə və panel boşluqlarına bax.', 'Hibrid sistem' => 'Yüksək gərginlikli batareyanın vəziyyətini cihazla ölçdür.', 'Təkər' => 'Yeyilməyə və istehsal tarixinə bax.', 'Təkər diski' => 'Çat və əyrilik üçün diskləri yoxlat.', 'Şüşə və silənlər' => 'Şüşədə çatı, silənləri və lyuku yoxla.', 'Kəmər' => 'Hər kəməri çək, burax və kilidlə.', 'Oturacaq' => 'Oturacağın bütün hərəkətlərini və qızdırıcısını yoxla.', 'Sürüşmə nəzarəti' => 'ESP və ABS lampalarına bax, kodları oxutdur.', 'Kilidlər' => 'Bütün qapıları, baqajı və kapotu aç-bağla.'];
function buy_post(): void {
  $s = fn($k, $n) => is_string($_POST[$k] ?? null) ? mb_substr(trim(mb_scrub($_POST[$k])), 0, $n) : ''; $v = ['vin' => $s('vin', 60), 'make' => $s('make', 40), 'model' => $s('model', 40), 'year' => $s('year', 4)]; $err = [];
  if ($v['vin'] !== '') { $r = vin_car($v['vin']); if (is_string($r)) $err['vin'] = $r; else { header('Cache-Control: no-store'); v_buy($r, $r['info']); return; } }
  else foreach (['make' => 'Markanı yaz və ya VIN-dən istifadə et.', 'model' => 'Modeli yaz.', 'year' => 'İli 4 rəqəmlə yaz.'] as $k => $m) if ($k === 'year' ? !year_ok($v[$k]) : $v[$k] === '') $err[$k] = $m;
  if ($err) { http_response_code(422); v_buy($v, null, $err); return; }
  go('/almadan?' . http_build_query(['marka' => $v['make'], 'model' => $v['model'], 'il' => $v['year']]));
}
function v_buy(array $v = [], ?array $i = null, array $err = []): void {
  if (!$v) $v = ['make' => gets('marka'), 'model' => gets('model'), 'year' => year_ok(gets('il', 4)) ? gets('il', 4) : ''];
  $name = car_name($v); $res = !$err && $v['make'] !== ''; $full = $res && $v['model'] !== '' && $v['year'] !== ''; $b = '<div class="w c">';
  $form = '<form method="post" action="/almadan"><label for="b-vin">Alacağın maşının VIN kodu</label><input id="b-vin" name="vin" maxlength="30" value="' . h($err ? $v['vin'] ?? '' : '') . '" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="17 simvol">' . (isset($err['vin']) ? '<p class="err" role="alert">' . h($err['vin']) . '</p>' : '') . '<p class="mut">VIN yoxdursa, marka, model və ili yaz:</p>' . car_fields($res ? [] : $v, $err, false) . '<button class="btn k">Yoxla</button></form>';
  if ($i !== null || $res) {
    if ($i && $i['warn']) $b .= '<div class="q sp"><b>VIN-i bir də yoxla.</b> Yoxlama rəqəmi uyğun gəlmir. Ya bir simvol səhv yazılıb, ya da VIN-ə müdaxilə olunub.</div>';
    if ($i) { $b .= '<h2>VIN nə deyir?</h2><p>Satanın dediyi və texpasport bununla uyğun gəlməlidir.</p>'; foreach ($i['rows'] as $k => $x) $b .= '<div class="s"><span>' . $k . '</span><b>' . h($x) . '</b></div>'; if (!$i['rows']) $b .= '<div class="q">Bu VIN haqqında məlumat tapılmadı. Simvolları texpasportla tutuşdur.</div>'; }
    if ($full) {
      $h = past($v); $tips = array_intersect_key(BUY_TIP, $h['c']['top'] ?? []);
      if (($h['c']['n'] ?? 0) >= 10 && $tips) { $b .= '<h2>Bu modeldə buna xüsusi bax</h2><p>Sürücülərin ən çox şikayət etdiyi hissələrdir:</p>'; foreach ($h['c']['top'] as $t => $_) if (isset($tips[$t])) $b .= '<div class="s"><span><b>' . $t . '</b><small>' . $tips[$t] . '</small></span></div>'; }
      $b .= vin_past($h, $name) . '<p>Satandan geri çağırışların düzəldildiyini göstərən sənəd istə.</p>';
    } else $b .= '<p class="mut" style="margin-top:14px">Model və il dəqiq bilinmədiyi üçün geri çağırışları göstərə bilmirik. Aşağıdakı siyahı hər maşına aiddir.</p>';
  } else $b .= $form;
  $b .= '<h2>Alıcının yoxlama siyahısı</h2><p>Maşının yanında telefonda işarələ. Seçimlər yalnız bu telefonda qalır.</p><div id="buy" data-car="' . h($name) . '">'; $n = 0;
  foreach (BUY as $t => $xs) { $b .= '<details class="pick"' . ($n ? '' : ' open') . "><summary><span><b>$t</b></span><i></i></summary>"; foreach ($xs as $x) { $b .= "<label class=\"ck\"><input type=\"checkbox\" name=\"b$n\"><span>$x</span></label>"; $n++; } $b .= '</details>'; }
  $b .= '</div><h2>Belə olsa, alma</h2><ul><li>VIN uyğun gəlmir və ya oxunmur</li><li>Satan ustaya baxışa razı olmur</li><li>Airbag lampası yanır və ya heç yanmır</li><li>Mühərrik qızır və ya antifrizdə yağ var</li><li>Behi maşına baxmadan istəyirlər</li></ul>';
  $b .= '<h2>Amerikadan gələn maşın</h2><p>Qəza və oğurluq qeydini <a href="https://www.nicb.org/vincheck" rel="noopener noreferrer">NICB VINCheck</a> saytında pulsuz axtarmaq olar (ingiliscə). Orada qeyd olmaması maşının qəzasız olduğunu təsdiqləmir. Maşın hərracdan alınıbsa, şəkillərini istə.</p>';
  $q = $full ? '/almadan?' . http_build_query(['marka' => $v['make'], 'model' => $v['model'], 'il' => $v['year']]) : '/almadan';
  $b .= '<div class="row"><a class="btn" href="/gomruk">Gömrüyü hesabla</a>' . wa($full ? "$name almadan əvvəl nəyə baxmalı:" : 'Maşın almadan əvvəl yoxlama siyahısı:', $q) . '</div>' . ($i !== null || $res ? '<h2>Başqa maşın</h2>' . $form : '') . '<p class="mut" style="margin-top:14px">VIN-i bazamızda saxlamırıq, yalnız ABŞ-ın rəsmi VIN bazasına (NHTSA) göndəririk. Bu siyahı ustanın qaldırıcıda baxışını əvəz etmir.</p></div>';
  page('Maşın almadan əvvəl yoxlama' . ($full ? ": $name" : ''), $res ? ($name ?: 'Maşın') : 'Almadan əvvəl yoxla', $res ? 'Almadan əvvəl nəyə baxmalı?' : 'Zavod qüsurları, zəif yerləri və yoxlama siyahısı.', $b);
}

/* ---------- 3. Gömrük kalkulyatoru ---------- */
// Mənbələr README-dədir. Dərəcə dəyişəndə bu blok və CUSTOMS_DATE yenilənməlidir.
const CUSTOMS_DATE = '2026-12-25'; const USD_AZN = 1.7;
const AGES = ['0' => '1 ilə qədər', '1' => '1–3 il', '3' => '3–4 il', '4' => '4–7 il', '7' => '7–10 il', '10' => '10 ildən çox'];
const FUELS = ['b' => 'Benzin', 'd' => 'Dizel', 'h' => 'Hibrid', 'e' => 'Elektromobil'];
/** Bütün məbləğlər manatla. $age: AGES açarı (ildən böyük). */
function customs(float $value, int $cc, string $fuel, int $age, float $usd = USD_AZN): array {
  $duty = $cc * ($cc <= 1500 ? ($age ? .7 : .4) : ($age ? 1.2 : .7)) * $usd;
  $old = $age >= 3; $ex = match (true) { $cc <= 2000 => $cc * .3, $cc <= 3000 => 600 + 5 * ($cc - 2000), $cc <= 4000 => 5600 + ($old ? 15 : 13) * ($cc - 3000), $cc <= 5000 => $old ? 20600 + 40 * ($cc - 4000) : 18600 + 35 * ($cc - 4000), default => $old ? 60600 + 80 * ($cc - 5000) : 53600 + 70 * ($cc - 5000) };
  if ($age >= 7) $ex *= $fuel === 'd' ? 2 : 1.5;
  $vat = .18 * ($value + $duty + $ex); $fee = 1000; foreach ([1000 => 15, 10000 => 60, 50000 => 120, 100000 => 200, 500000 => 300, 1000000 => 600] as $m => $f) if ($value <= $m) { $fee = $f; break; }
  $r = ['İdxal rüsumu' => $duty, 'Aksiz' => $ex, 'ƏDV (18%)' => $vat, 'Gömrük yığımı' => $fee, 'Elektron xidmət' => 35.4, 'Utilizasiya' => $age >= 7 ? 700 : ($age >= 4 ? 400 : 0)];
  return array_map(fn($x) => (int)round($x), $r);
}
function v_customs(): void {
  $in = ['q' => str_replace([' ', ','], ['', '.'], gets('q', 12)), 'v' => gets('v') === 'azn' ? 'azn' : 'usd', 'cc' => str_replace(' ', '', gets('cc', 8)), 'y' => isset(FUELS[gets('y')]) ? gets('y') : 'b', 'yas' => isset(AGES[gets('yas')]) ? gets('yas') : '4']; $err = []; $b = '<div class="w c">'; $res = '';
  if (isset($_GET['q'])) {
    if (!is_numeric($in['q']) || $in['q'] < 100 || $in['q'] > 5000000) $err['q'] = 'Qiyməti rəqəmlə yaz.';
    if ($in['y'] !== 'e' && (!ctype_digit($in['cc']) || $in['cc'] < 500 || $in['cc'] > 9000)) $err['cc'] = 'Mühərrikin həcmini sm³ ilə yaz: 1.5 litr = 1500.';
    if ($in['yas'] === '10') $res = '<div class="q"><b>Bu maşını gətirmək olmaz.</b><br>İstehsalından 10 ildən çox keçən minik avtomobilinin idxalı məhdudlaşdırılıb (Nazirlər Kabinetinin 29 mart 2023-cü il tarixli 94 nömrəli qərarı). Nadir (raritet) və müvəqqəti gətirilən maşınlar istisnadır.</div>';
    elseif ($in['y'] === 'e') $res = '<div class="q"><b>Elektromobili hesablamırıq.</b><br>3 ildən təzə elektromobildə idxal rüsumu 0% göstərilir, amma ƏDV güzəştinin hazırkı vəziyyəti haqqında mənbələr fərqlidir. Rəsmi kalkulyatordan istifadə et.</div>';
    elseif (!$err) {
      $val = $in['q'] * ($in['v'] === 'usd' ? USD_AZN : 1); $r = customs((float)$val, (int)$in['cc'], $in['y'], (int)$in['yas']); $sum = array_sum($r);
      $res = '<div class="q"><span class="mut">Təxmini gömrük xərci</span><br><b class="sum">' . num($sum) . ' manat</b></div>'; foreach ($r as $k => $x) if ($x) $res .= "<div class=\"s\"><span>$k</span><b>" . num($x) . ' manat</b></div>';
      $res .= '<div class="s"><span>Maşının qiyməti və daşınması</span><b>' . num((int)round($val)) . ' manat</b></div><div class="s"><span><b>Cəmi başa gəlir</b></span><b>' . num((int)round($val) + $sum) . ' manat</b></div><p class="mut" style="margin-top:14px">Üstünə ekspertiza, sertifikat, vəsiqə və qeydiyyat haqları da gəlir (hərəsi təxminən 30 manat), broker xərci ayrıcadır.' . ($in['y'] === 'h' ? ' Hibrid benzin dərəcəsi ilə hesablanıb, ƏDV güzəşti bitmiş sayılıb.' : '') . '</p>';
      $res .= wa('Gömrük hesabı: ' . FUELS[$in['y']] . ', ' . $in['cc'] . ' sm³, ' . AGES[$in['yas']] . '. Təxmini gömrük xərci ' . num($sum) . ' manat.', '/gomruk?' . http_build_query($in));
    }
  }
  $o = fn($n, $l, $a) => "<label for=\"g-$n\">$l</label><select id=\"g-$n\" name=\"$n\">" . implode('', array_map(fn($k, $t) => "<option value=\"$k\"" . ((string)$k === (string)$in[$n] ? ' selected' : '') . ">$t</option>", array_keys($a), $a)) . '</select>'; $e = fn($k) => isset($err[$k]) ? '<p class="err" role="alert">' . $err[$k] . '</p>' : '';
  $late = date('Y') !== substr(CUSTOMS_DATE, 0, 4) ? '<div class="q sp"><b>Dərəcələr köhnə ola bilər.</b> Axırıncı dəfə ' . date('d.m.Y', strtotime(CUSTOMS_DATE)) . ' tarixində yoxlanıb, yeni ildə dəyişə bilər.</div>' : '';
  $b .= $late . $res . '<form action="/gomruk"' . ($res ? ' style="margin-top:26px"' : '') . '><label for="g-q">Maşının qiyməti və Azərbaycana daşınması</label><div class="row mix"><input id="g-q" name="q" inputmode="decimal" required maxlength="12" value="' . h($in['q']) . '" placeholder="10000"><select name="v" aria-label="Valyuta"><option value="usd">dollar</option><option value="azn"' . ($in['v'] === 'azn' ? ' selected' : '') . '>manat</option></select></div>' . $e('q') . $o('y', 'Yanacaq', FUELS) . '<label for="g-cc">Mühərrikin həcmi, sm³</label><input id="g-cc" name="cc" inputmode="numeric" maxlength="6" value="' . h($in['cc']) . '" placeholder="1500">' . $e('cc') . $o('yas', 'İstehsal tarixindən nə qədər keçib?', AGES) . '<button class="btn k">Hesabla</button></form>';
  $b .= '<h2>Necə hesablanır?</h2><ul><li><b>Rüsum:</b> 1500 sm³-ə qədər hər sm³ üçün 0,4 dollar (təzə) və ya 0,7 dollar (işlənmiş), ondan böyükdə 0,7 və ya 1,2 dollar.</li><li><b>Aksiz:</b> 2000 sm³-ə qədər hər sm³ üçün 0,30 manat, sonra kəskin artır. 7 ildən köhnədə benzin üçün 1,5, dizel üçün 2 dəfə çoxdur.</li><li><b>ƏDV:</b> qiymət, rüsum və aksizin cəminin 18%-i.</li><li><b>Dollar:</b> 1,70 manat götürülüb.</li></ul><h2>Vacib</h2><p>Bu, təxmini hesabdır, dərəcələr ' . date('d.m.Y', strtotime(CUSTOMS_DATE)) . ' tarixində açıq mənbələrdən yoxlanıb. Gömrük maşının dəyərini öz bazasına görə daha yüksək götürə bilər. Azad ticarət sazişi olan ölkədə istehsal olunmuş maşın üçün mənşə sertifikatı varsa, rüsum tutulmaya bilər.</p><p>Maşını almadan əvvəl <a href="https://e.customs.gov.az" rel="noopener noreferrer">Dövlət Gömrük Komitəsinin portalında</a> rəsmi hesabla.</p></div>';
  if ($err) http_response_code(422); page('Avtomobil üçün gömrük kalkulyatoru', 'Gömrük kalkulyatoru', 'Xaricdən gələn maşının təxmini gömrük xərci.', $b);
}

/* ---------- 4. Xərc və yanacaq dəftəri ---------- */
const KINDS = ['fuel' => 'Yanacaq', 'oil' => 'Yağ dəyişmə', 'fix' => 'Təmir', 'part' => 'Ehtiyat hissəsi', 'tyre' => 'Təkər', 'wash' => 'Yuma', 'ins' => 'Sığorta', 'tax' => 'Cərimə və vergi', 'park' => 'Dayanacaq və yol', 'other' => 'Başqa'];
function money(int $q): string { return number_format($q / 100, $q % 100 ? 2 : 0, ',', ' ') . ' manat'; }
/** Tam bakdan tam baka: aralıqda vurulan litr / gedilən km. @return ?array{avg:float,last:float,km:int} */
function fuel_use(array $rows): ?array {
  $f = array_values(array_filter($rows, fn($r) => $r['kind'] === 'fuel' && $r['km'] && $r['cl'])); usort($f, fn($a, $b) => [(int)$a['km'], $a['id']] <=> [(int)$b['km'], $b['id']]);
  $from = null; $sum = $L = $K = 0; $last = null;
  foreach ($f as $r) { if ($from !== null) $sum += (int)$r['cl']; if (!(int)$r['full']) continue; if ($from !== null && ($d = (int)$r['km'] - $from) > 0) { $last = $sum / $d; $L += $sum; $K += $d; } $from = (int)$r['km']; $sum = 0; }
  return $K ? ['avg' => round($L / $K, 1), 'last' => round($last, 1), 'km' => $K] : null; // cl/km = l/100 km
}
function cost_post(array $c): void {
  $s = fn($k, $n = 20) => is_string($_POST[$k] ?? null) ? mb_substr(trim(mb_scrub($_POST[$k])), 0, $n) : ''; $dec = fn($x) => str_replace([' ', ','], ['', '.'], $x);
  $in = ['kind' => $s('kind'), 'sum' => $s('sum'), 'litr' => $s('litr'), 'km' => str_replace(' ', '', $s('km')), 'day' => $s('day'), 'note' => $s('note', 80), 'full' => $s('full') === '1' ? 1 : 0]; $err = []; $today = date('Y-m-d');
  if (!isset(KINDS[$in['kind']])) $in['kind'] = 'other'; $sum = $dec($in['sum']); $l = $in['kind'] === 'fuel' ? $dec($in['litr']) : '';
  if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $sum) || $sum <= 0) $err['sum'] = 'Məbləği rəqəmlə yaz.';
  if ($l !== '' && (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $l) || $l <= 0)) $err['litr'] = 'Litri rəqəmlə yaz.';
  if ($in['km'] !== '' && (!ctype_digit($in['km']) || $in['km'] < 1 || $in['km'] > 2000000)) $err['km'] = 'Yürüşü rəqəmlə yaz.';
  $d = DateTime::createFromFormat('!Y-m-d', $in['day']); if (!$d || $d->format('Y-m-d') !== $in['day'] || $in['day'] > date('Y-m-d', strtotime('+1 day')) || $in['day'] < '2000-01-01') $err['day'] = 'Tarixi düzgün yaz.';
  if (!$err && (int)q('SELECT COUNT(*) FROM expenses WHERE car_id=?', [$c['id']])->fetchColumn() >= 3000) $err['sum'] = 'Dəftər dolub, köhnə qeydləri sil.';
  if ($err) { http_response_code(422); v_cost($c, $in, $err); return; }
  $km = $in['km'] === '' ? null : (int)$in['km'];
  q('INSERT INTO expenses (car_id,day,kind,qepik,cl,km,full,note) VALUES (?,?,?,?,?,?,?,?)', [$c['id'], $in['day'], $in['kind'], (int)round($sum * 100), $l === '' ? null : (int)round($l * 100), $km, $in['kind'] === 'fuel' ? $in['full'] : 0, $in['note']]);
  if ($km && $km >= (int)$c['km'] && $in['day'] >= $c['km_at'] && $in['day'] <= $today) q('UPDATE cars SET km=?,km_at=? WHERE id=?', [$km, $in['day'], $c['id']]);
  if ($km && $in['kind'] === 'oil' && $c['oil_int'] && $km >= (int)$c['oil_km']) q('UPDATE cars SET oil_km=? WHERE id=?', [$km, $c['id']]);
  go('/xerc');
}
function v_cost(?array $c, array $in = [], array $err = []): void {
  if (!$c) { page('Xərc və yanacaq dəftəri', 'Xərc dəftəri', 'Maşına ayda nə qədər xərcləyirsən?', '<div class="w c"><p>Yanacaq, yağ və təmiri yaz. Sayt 100 km-ə sərfiyyatı və aylıq xərci özü hesablayacaq.</p><div class="q">Əvvəl maşınını əlavə et, qeydiyyat lazım deyil.</div><a class="btn k" href="/masinim">Maşınımı əlavə et</a></div>', 4); return; }
  $rows = q('SELECT * FROM expenses WHERE car_id=? ORDER BY day DESC, id DESC', [$c['id']])->fetchAll(); $m = date('Y-m'); $mon = $kind = []; $y = date('Y-m-d', strtotime('-1 year'));
  foreach ($rows as $r) { $k = substr($r['day'], 0, 7); $mon[$k] = ($mon[$k] ?? 0) + (int)$r['qepik']; if ($r['day'] > $y) $kind[$r['kind']] = ($kind[$r['kind']] ?? 0) + (int)$r['qepik']; } arsort($kind);
  $b = '<div class="w c">'; $use = fuel_use($rows);
  if ($rows) {
    $b .= '<div class="two"><div class="q"><span class="mut">Bu ay</span><br><b class="sum">' . money($mon[$m] ?? 0) . '</b></div><div class="q"><span class="mut">Sərfiyyat</span><br><b class="sum">' . ($use ? str_replace('.', ',', (string)$use['avg']) . ' l' : '?') . '</b>' . ($use ? '<br><span class="mut">100 km-ə, son: ' . str_replace('.', ',', (string)$use['last']) . '</span>' : '') . '</div></div>';
    if (!$use) $b .= '<p class="mut" style="margin-top:10px">Sərfiyyat üçün iki dəfə bakı tam doldur, hər dəfə litri və yürüşü yaz.</p>';
  }
  $v = $in + ['kind' => 'fuel', 'sum' => '', 'litr' => '', 'km' => '', 'day' => date('Y-m-d'), 'note' => '', 'full' => 1]; $e = fn($k) => isset($err[$k]) ? '<p class="err" role="alert">' . $err[$k] . '</p>' : '';
  $f = fn($n, $l, $x, $t = 'text') => "<div data-f=\"$n\"><label for=\"x-$n\">$l</label><input id=\"x-$n\" name=\"$n\" type=\"$t\" value=\"" . h((string)$v[$n]) . "\" $x>" . $e($n) . '</div>';
  $b .= '<h2>Yeni xərc</h2><form method="post" action="/xerc" id="cost"><label for="x-kind">Nə üçün?</label><select id="x-kind" name="kind">' . implode('', array_map(fn($k, $t) => "<option value=\"$k\"" . ($k === $v['kind'] ? ' selected' : '') . ">$t</option>", array_keys(KINDS), KINDS)) . '</select><div class="two">' . $f('sum', 'Məbləğ, manat', 'inputmode="decimal" required maxlength="10"') . $f('litr', 'Neçə litr?', 'inputmode="decimal" maxlength="7"') . $f('km', 'Yürüş, km', 'inputmode="numeric" maxlength="9" placeholder="' . km_now($c, date('Y-m-d')) . '"') . $f('day', 'Tarix', 'required', 'date') . '</div><div data-f="full"><label class="ck"><input type="checkbox" name="full" value="1"' . ($v['full'] ? ' checked' : '') . '><span>Bakı tam doldurdum</span></label></div>' . $f('note', 'Qeyd (istəyə bağlı)', 'maxlength="80"') . '<button class="btn k">Əlavə et</button></form><p class="mut" style="margin-top:10px">Yürüş yazsan, “Maşınım” səhifəsindəki yürüş də yenilənir. Yağ dəyişmədə yağ xatırlatması da yenidən hesablanır.</p>';
  if ($rows) {
    $b .= '<h2>Aylar üzrə</h2>'; $top = max($mon) ?: 1; $n = 0; foreach ($mon as $k => $x) { if ($n++ >= 6) break; $b .= meter(AY[(int)substr($k, 5)] . ' ' . substr($k, 0, 4), money($x), 100 * $x / $top, ''); }
    $b .= '<h2>Son bir ildə nəyə gedib?</h2>'; foreach ($kind as $k => $x) $b .= '<div class="s"><span>' . KINDS[$k] . '</span><b>' . money($x) . '</b></div>';
    $li = fn($r) => '<div class="s"><span><b>' . KINDS[$r['kind']] . '</b>, ' . money((int)$r['qepik']) . '<small class="mut">' . h(implode(' · ', array_filter([date('d.m.Y', strtotime($r['day'])), $r['cl'] ? str_replace('.', ',', (string)($r['cl'] / 100)) . ' l' . ($r['full'] ? ', tam bak' : '') : '', $r['km'] ? num((int)$r['km']) . ' km' : '', $r['note']]))) . '</small></span><form method="post" action="/xerc/sil" class="rm"><button class="lnk" name="id" value="' . $r['id'] . '" aria-label="' . KINDS[$r['kind']] . ' qeydini sil">Sil</button></form></div>';
    $b .= '<h2>Qeydlər</h2>' . implode('', array_map($li, array_slice($rows, 0, 15))); if (count($rows) > 15) $b .= '<details><summary><span><b>Köhnə qeydlər</b></span><i>' . (min(count($rows), 300) - 15) . '</i></summary>' . implode('', array_map($li, array_slice($rows, 15, 285))) . '</details>';
  }
  page('Xərc və yanacaq dəftəri', 'Xərc dəftəri', trim("{$c['make']} {$c['model']}"), $b . '</div>', 4);
}
const AY = [1 => 'Yanvar', 'Fevral', 'Mart', 'Aprel', 'May', 'İyun', 'İyul', 'Avqust', 'Sentyabr', 'Oktyabr', 'Noyabr', 'Dekabr'];
