<?php // php tests/test.php
$db = tempnam(sys_get_temp_dir(), 'uk'); $cf = "$db.php";
file_put_contents($cf, "<?php return ['url'=>'https://ustakod.radis.az','dsn'=>'sqlite:$db','salt'=>'x','test'=>true,'telegram_secret'=>'s'];");
putenv("USTAKOD_CONFIG=$cf"); require __DIR__ . '/../ustakod_app/lib.php'; install(); install();
$n = 0; function ok($c, $m) { global $n; $n++; if (!$c) { echo "XƏTA: $m\n"; exit(1); } }
ok(count(codes()) === 920 && count(array_filter(codes(), fn($x) => !$x['extra'])) === MAIN_CODES, 'kod sayı');
ok(count(rows('codes.txt')) + count(rows('codes-extra.txt')) === 920 + count(array_filter(rows('codes.txt'), fn($l) => $l[0] === '@')), 'təkrar kod');
ok(!preg_match('/\x{0307}|  |\.\./u', file_get_contents(APP . '/codes-extra.txt')), 'mətn təmizliyi');
foreach ([codes(), lamps(), symptoms()] as $set) foreach ($set as $x) { ok(in_array($x['level'], ['r','y','g','i'], true) && $x['title'] && $x['text'] && $x['tip'], $x['id']); foreach (array_merge($x['why'], $x['do']) as $t) ok($t !== '' && $t[0] !== '@', $x['id']); foreach ($x['rel'] ?? [] as $r) ok(isset(codes()[$r]) || isset(lamps()[$r]), "{$x['id']} -> $r"); }
foreach (['p0420'=>'P0420','0420'=>'P0420','P 0171'=>'P0171','kod p0300 cixir'=>'P0300','2015'=>'P2015','titreyir'=>null,'malibu 2015'=>null,'U0100'=>'U0100'] as $s => $w) ok(code_in((string)$s) === $w, "code_in $s");
foreach (['maşın titrəyir'=>'titreyir','qizir'=>'qizir','MAŞIN QIZIR'=>'qizir','əyləc tutmur'=>'eylec-zeif','İşə düşmür'=>'ise-dusmur','tormoz'=>'eylec-zeif','benzin iyi'=>'benzin-iyi','kondisioner'=>'kondisioner','yağ lampası'=>'yag-tezyiqi','check engine'=>'check-engine','tısbağa'=>'guc-az','remen səsi'=>'kemer-sesi','kolyos partladı'=>'teker-partlayib','probkada qızır'=>'tixacda-qizir','soba isitmir'=>'soba-isitmir','sükan titrəyir'=>'sukan-titreyir','çalada səs'=>'calada-tiqqilti','geri getmir'=>'geri-getmir','stop işığı yanmır'=>'stop-yanmir','təkər partladı'=>'teker-partlayib','yağ yeyir'=>'yag-yeyir','kapotdan tüstü'=>'kapotdan-tustu','duman işığı'=>'arxa-duman','adblue'=>'adblue'] as $s => $w) ok((search($s)[0]['id'] ?? '') === $w, "axtarış $s -> " . (search($s)[0]['id'] ?? '-'));
require APP . '/views.php';
ok(count(lamps()) === 116, 'lampa sayı ' . count(lamps())); foreach (lamps() as $x) ok(isset(ICONS[$x['icon']]) || $x['icon'] === 'abs' || preg_match('~^T:[A-Z0-9/]{1,5}$~', $x['icon']), "ikon {$x['id']}");
ok(count(symptoms()) === 75, 'əlamət sayı');
foreach (symptoms() as $x) ok($x['group'] !== '', "bölmə {$x['id']}");
$k = 0; foreach (file(APP . '/brands.txt', FILE_IGNORE_NEW_LINES) as $l) if ($l !== '' && $l[0] !== '#') { $k++; ok(substr_count($l, '|') === 6 && preg_match('/^[PBCU][0-3][0-9A-F]{3}\|[ryg]\|/', $l) && !str_contains($l, '||') && !str_contains($l, ';;'), "marka sətri $l"); }
ok(count(brand_codes()) === $k, 'marka kodu təkrarı'); foreach (brand_codes() as $x) ok(!isset(codes()[$x['id']]), "ümumi kodla toqquşma {$x['id']}");
ok(count(array_unique(array_column(all_pages(), 'url'))) === count(all_pages()), 'ünvan təkrarı'); ok(brand_codes('P1326')[0]['brand'] === 'hyundai-kia', 'P1326');
foreach (rows('notes.txt') as $l) { [$c, $s, $t] = explode('|', $l); ok(isset(codes()[$c], brands()[$s]) && $t !== '' && isset(notes($c)[$s]), "qeyd $l"); }
ok(search('əyləc lampası yandı')[0]['id'] === 'eylec', 'əyləc axtarışı');
ok(str_contains(brands()['bmw']['codes']['P1519']['title'], 'VANOS'), 'BMW P1519');
require_once APP . '/vin.php';
foreach (['1M8GDM9AXKP042788'=>1,'1G1ZD5ST0JF100001'=>0,'11111111111111111'=>1] as $v => $w) ok(vin_check((string)$v) === (bool)$w, "VIN yoxlama rəqəmi $v");
ok(vin_clean(' хта 217230-C0000001') === 'XTA217230C0000001', 'kiril VIN'); ok(vin_like('XTA217230C0000001') && vin_like('1G1ZD5STOJF100001') && !vin_like('P0420') && !vin_like('maşın titrəyir') && !vin_like('sukanagirlasib') && !vin_like('hyundai elantra 2012') && !vin_like('toyotacorolla2015') && vin_like('WVWZZZ 1KZ AW000001'), 'VIN tanıma');
ok(vin_error('XTA217230C000000') !== null && vin_error('1G1ZD5STOJF100001') !== null && vin_error('') !== null && vin_error('XTA217230C0000001') === null, 'VIN səhvi');
foreach (['A'=>2010,'J'=>2018,'V'=>2027,'W'=>1998,'Y'=>2000,'9'=>2009,'1'=>2001] as $k => $w) ok(vin_year("123456789{$k}1234567", 2027) === $w, "VIN ili $k");
$m = vin_info('1G1ZD5ST0JF100001', ['Make'=>'CHEVROLET','Model'=>'Malibu','ModelYear'=>'2018','BodyClass'=>'Sedan/Saloon','DisplacementL'=>'1.5','EngineCylinders'=>'4','FuelTypePrimary'=>'Gasoline','DriveType'=>'FWD/Front-Wheel Drive','TransmissionStyle'=>'Automatic','PlantCountry'=>'UNITED STATES (USA)','Trim'=>'LT (1LT)','Turbo'=>'Yes'], 2027);
ok($m['rows'] === ['Marka'=>'Chevrolet','Model'=>'Malibu','Buraxılış ili'=>'2018','Komplektasiya'=>'LT','Kuzov'=>'Sedan','Mühərrik'=>'1.5 litr, 4 silindr, turbo','Yanacaq'=>'Benzin','Ötürücü'=>'Ön çəkən','Sürət qutusu'=>'Avtomat','İstehsal ölkəsi'=>'ABŞ'] && $m['slug'] === 'chevrolet' && $m['warn'], 'Malibu VIN');
$m = vin_info('XTA217230C0000001', ['ErrorCode'=>'1,7'], 2027); ok($m['make'] === 'Lada' && $m['model'] === 'Priora hetçbek' && $m['rows']['Buraxılış ili'] === '2012 (dəqiq deyil)' && $m['slug'] === 'lada' && !$m['warn'], 'Lada VIN');
$m = vin_info('WDB2110061A000001', ['Make'=>'','ModelYear'=>'2001','PlantCountry'=>'GERMANY'], 2027); ok($m['model'] === 'E-Class (W211)' && $m['year'] === null && $m['slug'] === 'mercedes', 'Mercedes VIN: səhv il göstərilmir');
$m = vin_info('WVWZZZ1KZAW000001', ['Make'=>'VOLKSWAGEN','ModelYear'=>'2010'], 2027); ok(str_contains($m['model'], 'Golf') && $m['rows']['Buraxılış ili'] === '2010 (dəqiq deyil)', 'VW VIN');
ok(vin_info('VF1LZBR0A00000001', null, 2027)['rows'] === ['Marka'=>'Renault','İstehsalçının ölkəsi'=>'Fransa'], 'bazasız Renault'); ok(vin_info('99999999999999999', null, 2027)['make'] === null, 'naməlum VIN');
foreach (['KMHDU41BABU000001'=>'Elantra və ya i30 (ehtimal)','KMHCT41BACU000001'=>'Accent (ehtimal)','KMHJT81BABU000001'=>'Tucson (ehtimal)','KNADM411AC6000001'=>'Rio (ehtimal)','KNAGN411BC5000001'=>'Optima (ehtimal)','KNEJE55259K000001'=>'Sportage (ehtimal)','WVWZZZ16ZCM000001'=>'Jetta 6'] as $v => $w) ok(vin_info($v, [], 2027)['model'] === $w, "model $v: " . vin_info($v, [], 2027)['model']);
$m = vin_info('WVWZZZ16ZCM000001', ['Make'=>'VOLKSWAGEN','Model'=>'Jetta','ModelYear'=>'1982','PlantCountry'=>'MEXICO'], 2027); ok(!$m['known'] && $m['model'] === 'Jetta 6' && $m['year'] === 2012 && !$m['sure'], 'Avropa VW-si köhnə ABŞ modeli deyil');
[$t, $s] = vin_more(['EngineModel'=>'LFV - Direct Injection','EngineConfiguration'=>'In-Line','TransmissionSpeeds'=>'6','Doors'=>'4','CurbWeightLB'=>'3366','WheelSizeFront'=>'17','TopSpeedMPH'=>'130','PlantCity'=>'KANSAS CITY','BasePrice'=>'25220.00','AirBagLocFront'=>'x','AirBagLocKnee'=>'x','ABS'=>'Standard','BlindSpotMon'=>'Optional','TPMS'=>'Direct']);
ok($t === ['Mühərrikin kodu'=>'LFV','Mühərrikin quruluşu'=>'Sıravi','Qutunun pillə sayı'=>6,'Qapı sayı'=>4,'Çəkisi'=>'təxminən 1 530 kq','Diskin ölçüsü'=>'17 düym','Maksimal sürət'=>'təxminən 210 km/saat','Zavodun şəhəri'=>'Kansas City','ABŞ-da ilkin qiyməti'=>'25 220 dollardan'], 'texniki ' . json_encode($t, JSON_UNESCAPED_UNICODE));
ok($s === ['Airbaglər'=>'ön, diz','Standart'=>'ABS, təkər təzyiqi nəzarəti','Əlavə ola bilər'=>'kor nöqtə nəzarəti'], 'təhlükəsizlik'); ok(vin_more(['EngineModel'=>'DOHC MPI NU'])[0] === [], 'ingiliscə mühərrik mətni göstərilmir');
$r = recall_digest([['Component'=>'AIR BAGS','NHTSACampaignNumber'=>'1','ReportReceivedDate'=>'06/09/2019'],['Component'=>'STEERING:COLUMN','NHTSACampaignNumber'=>'2','parkIt'=>true],['Component'=>'AIR BAGS:FRONTAL','NHTSACampaignNumber'=>'3','ReportReceivedDate'=>'01/02/2020'],['Component'=>'YENİ','NHTSACampaignNumber'=>'4']]);
ok(count($r) === 3 && $r[0]['t'] === 'Sükan' && $r[0]['stop'] && $r[1]['n'] === ['1 (2019)','3 (2020)'] && $r[2]['t'] === 'Digər hissə', 'geri çağırış');
ok(recall_part('FUEL SYSTEM, GASOLINE:DELIVERY:FUEL PUMP')[0] === 'Yanacaq nasosu' && recall_part('ENGINE AND ENGINE COOLING:ENGINE')[0] === 'Mühərrik', 'hissə adı');
$k = array_keys(RECALL); foreach ($k as $a => $x) foreach (array_slice($k, 0, $a) as $y) ok(stripos($x, $y) !== 0, "RECALL sırası: $x əlçatmazdır");
ok(complaint_digest('{"count":2,"results":[{"components":"ENGINE,FUEL\/PROPULSION SYSTEM"},{"components":"ENGINE"}]}') === ['n'=>2,'top'=>['Mühərrik'=>2,'Yanacaq sistemi'=>1]] && complaint_digest('<html>') === null, 'şikayət');
$h = ['r'=>[],'c'=>['n'=>5,'top'=>[]]]; q('INSERT INTO cache (k,v,day) VALUES (?,?,?)', [substr(hash('sha256', 'a|b|2018'), 0, 40), json_encode($h), date('Y-m-d')]); ok(vin_history('A', 'B', 2018) === $h, 'keş');
foreach (VIN_BRAND as $k => $x) ok(isset(brands()[$k]), "VIN markası $k"); foreach (VIN_AZ as $k => $x) foreach ($x as $en => $az) ok(vin_az($k, (string)$en) === $az, "tərcümə $en");
require_once APP . '/tools.php';
foreach (combos() as $r) { ok(count($r['if']) > 1 && in_array($r['level'], ['r','y','g'], true) && count($r['do']) > 2, "qayda {$r['title']}"); foreach ($r['if'] as $g) foreach ($g as $k) ok(str_ends_with($k, '*') ? (bool)array_filter(array_keys(codes()), fn($c) => str_starts_with($c, substr($k, 0, -1))) : isset(codes()[$k]) || isset(lamps()[$k]) || isset(symptoms()[$k]), "qaydada naməlum açar $k"); }
ok(codes_in('p0300, P 0171;0420 malibu U-0100') === ['P0300','P0171','P0420','U0100'], 'kod siyahısı ' . implode(' ', codes_in('p0300, P 0171;0420 malibu U-0100')));
$a = analyze(['P0300','P0171','P0420'], [], []); ok($a['level'] === 'y' && count($a['hits']) === 3 && $a['hits'][0]['used'] && count($a['why']) > 3, 'analiz kodlar');
$a = analyze([], ['temperatur','batareya'], []); ok($a['level'] === 'r' && $a['hits'][0]['title'] === 'Kəmər qırılmış ola bilər', 'analiz kəmər');
$a = analyze([], ['abs'], []); ok(!$a['hits'] && $a['level'] === 'y', 'tək lampa qayda tapmır'); $a = analyze(['P0505'], [], []); ok(!$a['hits'], 'bir kod iki qrupu ödəmir'); $a = analyze(['C0035'], [], []); ok(!$a['hits'], 'C0* tək');
$a = analyze(['P1326','P1999'], [], []); ok($a['many'] === ['P1326'] && $a['none'] === ['P1999'] && $a['level'] === 'y', 'marka kodu'); ok(isset(analyze(['P1326'], [], [], brand_slug('hyundai'))['items']['P1326']), 'marka ilə');
ok(brand_slug('škoda') !== null || brand_slug('Skoda') !== null, 'Skoda'); ok(brand_slug('Yoxdur') === null, 'naməlum marka');
foreach (COMPLAINT as $t) ok(isset(BUY_TIP[$t]), "alış məsləhəti $t");
ok(customs(17000, 2000, 'b', 4) === ['İdxal rüsumu'=>4080,'Aksiz'=>600,'ƏDV (18%)'=>3902,'Gömrük yığımı'=>120,'Elektron xidmət'=>35,'Utilizasiya'=>400], 'gömrük ' . json_encode(customs(17000, 2000, 'b', 4)));
ok(customs(1000, 1500, 'b', 0)['İdxal rüsumu'] === 1020 && customs(1000, 1500, 'b', 1)['İdxal rüsumu'] === 1785 && customs(1000, 1501, 'b', 0)['İdxal rüsumu'] === 1786, 'rüsum həddi');
foreach ([[2000,1,600],[3000,1,5600],[4000,1,18600],[4000,3,20600],[5000,1,53600],[5000,3,60600],[6000,3,140600],[2000,7,900]] as [$cc, $y, $w]) ok(customs(1, $cc, 'b', $y)['Aksiz'] === $w, "aksiz $cc/$y"); ok(customs(1, 2000, 'd', 7)['Aksiz'] === 1200, 'dizel aksizi'); ok(customs(1000, 1500, 'b', 1)['Gömrük yığımı'] === 15 && customs(2e6, 1500, 'b', 1)['Gömrük yığımı'] === 1000, 'yığım');
$f = fn($id, $km, $cl, $full) => ['id'=>$id,'kind'=>'fuel','km'=>$km,'cl'=>$cl,'full'=>$full]; ok(fuel_use([$f(1, 1000, 4000, 1)]) === null && fuel_use([$f(4, 2000, 5000, 1), $f(1, 1000, 4000, 1), $f(2, 1200, 2000, 0), $f(3, 1500, 2000, 1)]) === ['avg'=>9.0,'last'=>10.0,'km'=>1000], 'sərfiyyat');
ok(money(123456) === '1 234,56 manat' && money(5000) === '50 manat', 'pul');
ok(date_default_timezone_get() === 'Asia/Baku', 'saat qurşağı');
ok(search('zzzz') === [], 'boş axtarış');
$c = ['make'=>'A','model'=>'B','km'=>89400,'km_at'=>'2026-12-01','monthly'=>1500,'oil_km'=>84000,'oil_int'=>8000,'ins'=>'2027-01-18','insp'=>'2027-04-02'];
ok(km_now($c, '2026-12-31') === 90900, 'km'); ok(days_to('2027-01-18', '2026-12-25') === 24, 'gün');
$d = due($c, '2026-12-25'); ok(count($d) === 1 && $d[0][2] === 30, 'sığorta 24 gün');
ok(due($c, '2027-01-11')[0][2] === 7 && due($c, '2027-01-17')[0][2] === 1 && due($c, '2027-01-18')[0][2] === 0, 'pillələr');
ok(!array_filter(due($c, '2027-01-19'), fn($x) => $x[0] === 'ins'), 'keçmiş'); ok(array_values(array_filter(due($c, '2027-02-20'), fn($x) => $x[0] === 'oil'))[0][2] === 0, 'yağ');
foreach (['https://fcm.googleapis.com/fcm/send/a'=>1,'https://web.push.apple.com/x'=>1,'http://fcm.googleapis.com/a'=>0,'https://evil.com/a'=>0,'https://fcm.googleapis.com.evil.com/'=>0,'https://fcm.googleapis.com:22/'=>0,'https://localhost/'=>0] as $u => $w) ok(push_ok($u) === (bool)$w, $u);
[$pem, $pub] = vapid(); ok(strlen(base64_decode(strtr($pub, '-_', '+/'))) === 65, 'vapid açarı');
for ($i = 0; $i < 300; $i++) { [$a, $b, $s] = explode('.', vapid_jwt('https://x.y', $pem)); $s = base64_decode(strtr($s, '-_', '+/')); ok(strlen($s) === 64, 'imza uzunluğu');
  $e = ''; foreach (str_split($s, 32) as $v) { $v = ltrim($v, "\0"); if (ord($v[0]) > 127) $v = "\0$v"; $e .= "\x02" . chr(strlen($v)) . $v; } ok(openssl_verify("$a.$b", "\x30" . chr(strlen($e)) . $e, openssl_pkey_get_details(openssl_pkey_get_private($pem))['key'], OPENSSL_ALGO_SHA256) === 1, 'imza'); }
unlink($db); unlink($cf); echo "$n yoxlama keçdi\n";
