<?php
declare(strict_types=1);
/* VIN oxuma. VIN heç yerdə saxlanmır: nə bazada, nə jurnalda. Təfərrüat NHTSA vPIC-dən gəlir, istehsalçını, ölkəni və bəzi modelləri özümüz tanıyırıq. */

// ilk üç (və ya iki) simvol => marka
const VIN_MAKE = ['XTA'=>'Lada','X9L'=>'Chevrolet','XUU'=>'Chevrolet','XWB'=>'Daewoo','X7L'=>'Renault','X4X'=>'BMW','XWE'=>'Kia','X9F'=>'Ford','Z8N'=>'Nissan','XW7'=>'Toyota',
  'WVW'=>'Volkswagen','WV1'=>'Volkswagen','WV2'=>'Volkswagen','WVG'=>'Volkswagen','WAU'=>'Audi','WA1'=>'Audi','WUA'=>'Audi','TRU'=>'Audi','TMB'=>'Škoda','VSS'=>'SEAT','WP0'=>'Porsche','WP1'=>'Porsche',
  'WBA'=>'BMW','WBS'=>'BMW','WBX'=>'BMW','WBY'=>'BMW','WMW'=>'MINI','WDB'=>'Mercedes-Benz','WDD'=>'Mercedes-Benz','WDC'=>'Mercedes-Benz','WDF'=>'Mercedes-Benz','W1K'=>'Mercedes-Benz','W1N'=>'Mercedes-Benz','W1V'=>'Mercedes-Benz','WME'=>'Smart',
  'W0L'=>'Opel','W0V'=>'Opel','WF0'=>'Ford','NM0'=>'Ford','VF1'=>'Renault','VF3'=>'Peugeot','VF7'=>'Citroën','UU1'=>'Dacia','ZFA'=>'Fiat','ZAR'=>'Alfa Romeo','SAJ'=>'Jaguar','SAL'=>'Land Rover','SHH'=>'Honda','SHS'=>'Honda','SJN'=>'Nissan','YV1'=>'Volvo','YS3'=>'Saab',
  'SB1'=>'Toyota','NMT'=>'Toyota','VNK'=>'Toyota','JTH'=>'Lexus','JTJ'=>'Lexus','JT'=>'Toyota','NLH'=>'Hyundai','TMA'=>'Hyundai','KMH'=>'Hyundai','KM8'=>'Hyundai','KNA'=>'Kia','KND'=>'Kia','KNE'=>'Kia','U5Y'=>'Kia','U6Y'=>'Kia','KL1'=>'Chevrolet','KLA'=>'Daewoo','KPT'=>'SsangYong',
  'JMZ'=>'Mazda','JM1'=>'Mazda','JM3'=>'Mazda','JMB'=>'Mitsubishi','JMY'=>'Mitsubishi','JA3'=>'Mitsubishi','JA4'=>'Mitsubishi','JN'=>'Nissan','JH'=>'Honda','JF'=>'Subaru','JS'=>'Suzuki','LSJ'=>'MG','LGW'=>'Great Wall / Haval','LVV'=>'Chery'];
// istehsalçının qeydiyyat ölkəsi, uzun açar öndədir
const VIN_LAND = ['XWB'=>'Özbəkistan','NA'=>'İran','NL'=>'Türkiyə','NM'=>'Türkiyə','TM'=>'Çexiya','TR'=>'Macarıstan','UU'=>'Rumıniya','U5'=>'Slovakiya','U6'=>'Slovakiya','VF'=>'Fransa','VN'=>'Fransa','VS'=>'İspaniya','YV'=>'İsveç','YS'=>'İsveç','XT'=>'Rusiya','XW'=>'Rusiya','XU'=>'Rusiya','X4'=>'Rusiya','X7'=>'Rusiya','X9'=>'Rusiya','Z8'=>'Rusiya','Z9'=>'Rusiya','ZA'=>'İtaliya','ZF'=>'İtaliya','SA'=>'Böyük Britaniya','SB'=>'Böyük Britaniya','SH'=>'Böyük Britaniya','SJ'=>'Böyük Britaniya','KL'=>'Cənubi Koreya','KM'=>'Cənubi Koreya','KN'=>'Cənubi Koreya','KP'=>'Cənubi Koreya','W'=>'Almaniya','J'=>'Yaponiya','L'=>'Çin','1'=>'ABŞ','4'=>'ABŞ','5'=>'ABŞ','2'=>'Kanada','3'=>'Meksika'];
const VIN_LADA = ['1117'=>'Kalina universal','1118'=>'Kalina sedan','1119'=>'Kalina hetçbek','2101'=>'2101','2103'=>'2103','2104'=>'2104','2105'=>'2105','2106'=>'2106','2107'=>'2107','2108'=>'2108','2109'=>'2109 və ya 21099','2110'=>'2110','2111'=>'2111','2112'=>'2112','2113'=>'2113','2114'=>'2114','2115'=>'2115','2121'=>'Niva','2131'=>'Niva (5 qapılı)','2170'=>'Priora sedan','2171'=>'Priora universal','2172'=>'Priora hetçbek','2190'=>'Granta sedan','2191'=>'Granta liftbek','2192'=>'Kalina 2 hetçbek','2194'=>'Kalina 2 universal'];
const VIN_VAG = ['Volkswagen'=>['1H'=>'Golf 3 və ya Vento','1J'=>'Golf 4 və ya Bora','16'=>'Jetta 6','CD'=>'Golf 8','1F'=>'Eos','1C'=>'New Beetle','5C'=>'Beetle','3D'=>'Phaeton','3H'=>'Arteon','1K'=>'Golf 5, Golf 6 və ya Jetta 5','5K'=>'Golf 6','AU'=>'Golf 7','3B'=>'Passat B5','3C'=>'Passat B6, B7 və ya CC','3G'=>'Passat B8','5N'=>'Tiguan','7L'=>'Touareg','7P'=>'Touareg','9N'=>'Polo','6R'=>'Polo','2K'=>'Caddy'],
  'Škoda'=>['1Z'=>'Octavia 2','5E'=>'Octavia 3','5J'=>'Fabia 2 və ya Roomster','3T'=>'Superb 2'], 'Audi'=>['8P'=>'A3','8E'=>'A4 (B6 və ya B7)','8K'=>'A4 (B8)','4F'=>'A6 (C6)','4G'=>'A6 və ya A7 (C7)','4L'=>'Q7','8R'=>'Q5']];
const VIN_MB = ['124'=>'W124','202'=>'C-Class (W202)','203'=>'C-Class (W203)','204'=>'C-Class (W204)','205'=>'C-Class (W205)','210'=>'E-Class (W210)','211'=>'E-Class (W211)','212'=>'E-Class (W212)','213'=>'E-Class (W213)','220'=>'S-Class (W220)','221'=>'S-Class (W221)','222'=>'S-Class (W222)','163'=>'ML (W163)','168'=>'A-Class (W168)','169'=>'A-Class (W169)','245'=>'B-Class (W245)','639'=>'Vito və ya Viano (W639)','906'=>'Sprinter (W906)'];
const VIN_YEAR10 = ['Lada','Volkswagen','Audi','Škoda','SEAT','Hyundai','Kia','Opel','Chevrolet','Volvo']; // Avropa VIN-ində də 10-cu simvol adətən ili göstərən markalar
const VIN_BRAND = ['chevrolet'=>['Chevrolet','Opel','GMC','Buick','Cadillac','Pontiac','Saturn'],'hyundai-kia'=>['Hyundai','Kia','Genesis'],'toyota'=>['Toyota','Lexus','Scion'],'mercedes'=>['Mercedes-Benz'],'volkswagen'=>['Volkswagen','Audi','Škoda','SEAT'],'nissan'=>['Nissan','Infiniti'],'ford'=>['Ford','Lincoln','Mercury'],'bmw'=>['BMW','MINI'],'honda'=>['Honda','Acura'],'mazda'=>['Mazda'],'subaru'=>['Subaru'],'renault'=>['Renault','Dacia'],'lada'=>['Lada']];
// NHTSA-nın ingiliscə dəyərləri => azərbaycanca. Siyahıda olmayan dəyər göstərilmir.
const VIN_AZ = [
  'BodyClass'=>['Sedan'=>'Sedan','Hatchback'=>'Hetçbek','Sport Utility Vehicle'=>'Yolsuzluq (SUV)','Crossover'=>'Krossover','Coupe'=>'Kupe','Convertible'=>'Kabriolet','Roadster'=>'Rodster','Wagon'=>'Universal','Minivan'=>'Miniven','Pickup'=>'Pikap','Sport Utility Truck'=>'Pikap','Cargo Van'=>'Yük furqonu','Van'=>'Furqon','Truck'=>'Yük maşını','Bus'=>'Avtobus'],
  'FuelTypePrimary'=>['Gasoline'=>'Benzin','Diesel'=>'Dizel','Electric'=>'Elektrik','Flexible'=>'Benzin və etanol','Compressed Natural'=>'Təbii qaz','Liquefied Petroleum'=>'Maye qaz','Fuel Cell'=>'Hidrogen','Compressed Hydrogen'=>'Hidrogen'],
  'ElectrificationLevel'=>['BEV'=>'Elektromobil','PHEV'=>'Şarj olunan hibrid','Mild HEV'=>'Yüngül hibrid','Strong HEV'=>'Hibrid','HEV'=>'Hibrid'],
  'DriveType'=>['FWD'=>'Ön çəkən','RWD'=>'Arxa çəkən','AWD'=>'Dörd çəkən (AWD)','4WD'=>'Dörd çəkən (4WD)','4x2'=>'İki təkər çəkir'],
  'TransmissionStyle'=>['Automatic'=>'Avtomat','Manual'=>'Mexaniki','Continuously'=>'Variator (CVT)','Electronic Continuously'=>'Variator (e-CVT)','Dual-Clutch'=>'Robot, iki muftalı','Automated Manual'=>'Robot'],
  'PlantCountry'=>['UNITED STATES'=>'ABŞ','CANADA'=>'Kanada','MEXICO'=>'Meksika','JAPAN'=>'Yaponiya','SOUTH KOREA'=>'Cənubi Koreya','KOREA'=>'Cənubi Koreya','GERMANY'=>'Almaniya','UNITED KINGDOM'=>'Böyük Britaniya','ENGLAND'=>'Böyük Britaniya','FRANCE'=>'Fransa','ITALY'=>'İtaliya','SPAIN'=>'İspaniya','SWEDEN'=>'İsveç','BELGIUM'=>'Belçika','NETHERLANDS'=>'Niderland','AUSTRIA'=>'Avstriya','HUNGARY'=>'Macarıstan','SLOVAKIA'=>'Slovakiya','CZECH'=>'Çexiya','POLAND'=>'Polşa','ROMANIA'=>'Rumıniya','FINLAND'=>'Finlandiya','PORTUGAL'=>'Portuqaliya','TURKEY'=>'Türkiyə','RUSSIA'=>'Rusiya','CHINA'=>'Çin','INDIA'=>'Hindistan','THAILAND'=>'Tailand','BRAZIL'=>'Braziliya','ARGENTINA'=>'Argentina','SOUTH AFRICA'=>'Cənubi Afrika','AUSTRALIA'=>'Avstraliya'],
];

/** Yazılanı VIN şəklinə salır: boşluq və tire çıxır, kirillə yazılmış oxşar hərflər latına çevrilir. */
function vin_clean(string $s): string {
  return (string)preg_replace('/[\s.\-]+/u', '', strtr(mb_strtoupper($s), ['А'=>'A','В'=>'B','Е'=>'E','К'=>'K','М'=>'M','Н'=>'H','О'=>'O','Р'=>'P','С'=>'C','Т'=>'T','У'=>'Y','Х'=>'X','İ'=>'I']));
}
/** Axtarışa yazılan söz VIN-dirmi (səhv simvollu olsa belə)? */
function vin_like(string $s): bool {
  // "hyundai elantra 2012" kimi adi axtarış VIN deyil: uzun söz və ya 8+ hərf ardıcıllığı
  foreach (preg_split('/\s+/', trim($s)) as $w) if (preg_match('/^\p{L}{5,}$/u', $w) && stripos($w, 'zzz') === false) return false;
  $v = vin_clean($s); return !preg_match('/[A-Z]{8}/', $v) && (bool)preg_match('/^(?=.*[A-Z])(?=(?:.*\d){4})[A-Z0-9]{15,19}$/', $v);
}
function vin_error(string $v): ?string {
  if ($v === '') return 'VIN kodu yaz.';
  if (preg_match('/[IOQ]/', $v)) return 'VIN-də I, O və Q hərfləri olmur. Bəlkə 1 və ya 0-dır?';
  if (!preg_match('/^[A-Z0-9]*$/', $v)) return 'VIN yalnız latın hərflərindən və rəqəmlərdən ibarətdir.';
  if (strlen($v) !== 17) return 'VIN 17 simvol olmalıdır, sən ' . strlen($v) . ' simvol yazmısan.';
  return null;
}
function vin_check(string $v): bool { // 9-cu simvol yoxlama rəqəmidir (Şimali Amerika üçün məcburidir)
  $m = array_combine(str_split('ABCDEFGHJKLMNPRSTUVWXYZ'), [1,2,3,4,5,6,7,8,1,2,3,4,5,7,9,2,3,4,5,6,7,8,9]); $n = 0;
  foreach ([8,7,6,5,4,3,2,10,0,9,8,7,6,5,4,3,2] as $i => $w) $n += $w * (ctype_digit($v[$i]) ? (int)$v[$i] : $m[$v[$i]]);
  return $v[8] === ($n % 11 === 10 ? 'X' : (string)($n % 11));
}
function vin_year(string $v, int $max): ?int {
  $i = strpos('ABCDEFGHJKLMNPRSTVWXY123456789', $v[9]); if ($i === false) return null;
  $y = 1980 + $i; while ($y + 30 <= $max) $y += 30; return $y;
}
function vin_prefix(array $m, string $v): ?string { foreach ([3, 2, 1] as $n) if (isset($m[substr($v, 0, $n)])) return $m[substr($v, 0, $n)]; return null; }
function vin_az(string $k, string $x): ?string { foreach (VIN_AZ[$k] as $en => $az) if ($x !== '' && stripos($x, (string)$en) === 0) return $az; return null; }

/** NHTSA-dan məlumat, cavab yoxdursa null. */
function vin_fetch(string $v): ?array {
  $c = curl_init('https://vpic.nhtsa.dot.gov/api/vehicles/DecodeVinValues/' . rawurlencode($v) . '?format=json');
  curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 9, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS]);
  $r = json_decode((string)curl_exec($c), true)['Results'][0] ?? null; return is_array($r) ? $r : null;
}
/** Bir VIN haqqında bilinənlər: make, model, year, sure (il dəqiqdir), slug, rows [ad => dəyər], warn */
function vin_info(string $v, ?array $api, int $max): array {
  // ZZZ olan VIN Avropa bazarı üçündür, NHTSA onu köhnə ABŞ modeli kimi oxuya bilər: yalnız marka və zavod ölkəsi götürülür
  if ($api && substr($v, 3, 3) === 'ZZZ') $api = array_intersect_key($api, ['Make' => 1, 'PlantCountry' => 1]);
  $g = fn($k) => is_scalar($api[$k] ?? null) ? trim((string)$api[$k]) : ''; $us = strpbrk($v[0], '12345') !== false;
  $make = vin_prefix(VIN_MAKE, $v); $raw = $g('Make');
  if ($raw !== '') { $names = array_merge(...array_values(VIN_BRAND), ...[array_values(VIN_MAKE)]); $found = null; foreach ($names as $n) if (strcasecmp(plain($n), plain($raw)) === 0) $found = $n; $make = $found ?? mb_convert_case($raw, MB_CASE_TITLE); }
  $model = $g('Model'); $known = $model !== '';
  if (!$known) $model = match (true) {
    $make === 'Lada' && str_starts_with($v, 'XTAGFL') => 'Vesta', $make === 'Lada' => VIN_LADA[substr($v, 3, 4)] ?? '',
    isset(VIN_VAG[$make]) && substr($v, 3, 3) === 'ZZZ' => VIN_VAG[$make][substr($v, 6, 2)] ?? '', $make === 'Mercedes-Benz' => VIN_MB[substr($v, 3, 3)] ?? '', default => '' };
  $year = null; $sure = false;
  if (($known || $us) && ctype_digit($g('ModelYear'))) { $year = (int)$g('ModelYear'); $sure = true; }
  elseif ($us || in_array($make, VIN_YEAR10, true)) $year = vin_year($v, $max);
  if ($model === '' && in_array($make, ['Hyundai', 'Kia'], true) && ($km = vin_korea($make, $v, $year)) !== '') $model = "$km (ehtimal)";
  $eng = []; $l = (float)$g('DisplacementL'); if ($l > 0) $eng[] = number_format($l, 1, '.', '') . ' litr';
  if ((int)$g('EngineCylinders') > 0) $eng[] = (int)$g('EngineCylinders') . ' silindr'; if (strcasecmp($g('Turbo'), 'Yes') === 0) $eng[] = 'turbo';
  $hp = (int)round((float)$g('EngineHP')); $land = vin_az('PlantCountry', $g('PlantCountry')); $reg = vin_prefix(VIN_LAND, $v);
  $rows = array_filter(['Marka' => $make, 'Model' => $model, 'Buraxılış ili' => $year ? $year . ($sure ? '' : ' (dəqiq deyil)') : null, 'Komplektasiya' => trim((string)preg_replace('/\s*\(.*?\)/', '', $g('Trim'))),
    'Kuzov' => vin_az('BodyClass', $g('BodyClass')), 'Mühərrik' => implode(', ', $eng), 'Gücü' => $hp ? "$hp at gücü" : null, 'Yanacaq' => vin_az('FuelTypePrimary', $g('FuelTypePrimary')), 'Hibrid və ya elektrik' => vin_az('ElectrificationLevel', $g('ElectrificationLevel')),
    'Ötürücü' => vin_az('DriveType', $g('DriveType')), 'Sürət qutusu' => vin_az('TransmissionStyle', $g('TransmissionStyle')), $land ? 'İstehsal ölkəsi' : 'İstehsalçının ölkəsi' => $land ?? $reg], fn($x) => $x !== null && $x !== '');
  $slug = null; foreach (VIN_BRAND as $s => $n) if (in_array($make, $n, true)) $slug = $s;
  return ['make' => $make, 'model' => $model, 'year' => $year, 'sure' => $sure, 'known' => $known, 'slug' => $slug, 'rows' => $rows, 'warn' => $us && !vin_check($v)];
}

/* ---------- Hyundai və Kia: 4-cü simvol model ailəsini göstərir (mənbə: Wikibooks, VIN codes) ---------- */
function vin_korea(string $make, string $v, ?int $y): string {
  if (!$y) return ''; $c = $v[3];
  if ($make === 'Hyundai') return match (true) {
    $c === 'A' => 'i10', $c === 'B' => $y >= 2010 ? 'i20 və ya i10' : 'Getz', $c === 'C' && $y >= 2017 => 'Accent və ya Ioniq', $c === 'C' && $y >= 2000 => 'Accent', $c === 'D' && $y >= 2007 => 'Elantra və ya i30', $c === 'D' && $y >= 2001 => 'Elantra',
    $c === 'E' && $y >= 2006 => 'Sonata', $c === 'W' && $y >= 1999 && $y <= 2005 => 'Sonata', $c === 'L' && $y >= 2020 => 'Sonata və ya Elantra', $c === 'L' && $y >= 2011 => 'i40', $c === 'F' && $y >= 2006 => 'Azera (Grandeur)', $c === 'J' && $y >= 2005 => 'Tucson', $c === 'S' && $y >= 2001 => 'Santa Fe', $c === 'T' && $y >= 2012 => 'Veloster', $c === 'K' && $y >= 2018 => $y >= 2022 ? 'Kona və ya Ioniq 5' : 'Kona', $c === 'R' && $y >= 2019 => 'Palisade və ya Venue', default => '' };
  if ($y >= 2010) return ['D'=>'Rio','F'=>'Cerato (Forte)','G'=>$y >= 2021 ? 'K5' : 'Optima','H'=>'Ceed','J'=>'Soul','M'=>'Carnival (Sedona)','N'=>'Carnival','P'=>'Sportage və ya Sorento','R'=>'Sorento','C'=>$y >= 2022 ? 'Niro və ya EV6' : 'Niro','E'=>'Stinger və ya Seltos'][$c] ?? '';
  return ['DC'=>'Rio','DE'=>'Rio','FE'=>'Cerato (Spectra)','FF'=>'Ceed','FG'=>'Carens (Rondo)','GD'=>'Magentis (Optima)','GE'=>'Magentis (Optima)','JC'=>'Sorento','JD'=>'Sorento','JE'=>'Sportage','JF'=>'Sportage','LD'=>'Opirus (Amanti)','MB'=>'Carnival (Sedona)','UP'=>'Carnival (Sedona)'][substr($v, 3, 2)] ?? '';
}

/* ---------- Əlavə texniki məlumat ---------- */
const VIN_SAFE = ['ABS'=>'ABS','ESC'=>'sürüşmə nəzarəti (ESC)','TractionControl'=>'dartma nəzarəti','TPMS'=>'təkər təzyiqi nəzarəti','RearVisibilitySystem'=>'arxa kamera','ForwardCollisionWarning'=>'toqquşma xəbərdarlığı','CIB'=>'avtomatik əyləc','PedestrianAutomaticEmergencyBraking'=>'piyada üçün avtomatik əyləc','BlindSpotMon'=>'kor nöqtə nəzarəti','LaneDepartureWarning'=>'zolaqdan çıxma xəbərdarlığı','LaneKeepSystem'=>'zolaqda saxlama','AdaptiveCruiseControl'=>'adaptiv kruiz','RearCrossTrafficAlert'=>'arxadan keçən maşın xəbərdarlığı','ParkAssist'=>'parkinq köməyi','KeylessIgnition'=>'açarsız işə salma','DaytimeRunningLight'=>'gündüz işıqları'];
/** @return array{0:array,1:array} [texniki sətirlər, təhlükəsizlik sətirləri] */
function vin_more(array $api): array {
  $g = fn($k) => is_scalar($api[$k] ?? null) ? trim((string)$api[$k]) : ''; $n = fn($k) => (float)$g($k);
  $e = explode(' - ', $g('EngineModel'))[0]; $conf = match (true) { stripos($g('EngineConfiguration'), 'In-Line') === 0 => 'Sıravi', stripos($g('EngineConfiguration'), 'V-Shaped') === 0 => 'V şəkilli', stripos($g('EngineConfiguration'), 'Horizontally') === 0 => 'Oppozit', default => '' };
  $bag = []; foreach (['Front'=>'ön','Side'=>'yan','Curtain'=>'pərdə','Knee'=>'diz','SeatCushion'=>'oturacaq'] as $k => $t) if ($g("AirBagLoc$k") !== '') $bag[] = $t;
  $tech = array_filter(['Mühərrikin kodu' => preg_match('/^(?=.*[A-Z])[A-Z0-9+\/.-]{2,12}$/', $e) ? $e : '', 'Mühərrikin quruluşu' => $conf, 'Qutunun pillə sayı' => $n('TransmissionSpeeds') ? (int)$n('TransmissionSpeeds') : '', 'Qapı sayı' => $n('Doors') ? (int)$n('Doors') : '', 'Oturacaq sayı' => $n('Seats') ? (int)$n('Seats') : '',
    'Çəkisi' => $n('CurbWeightLB') ? 'təxminən ' . num((int)round($n('CurbWeightLB') * .45359 / 10) * 10) . ' kq' : '', 'Diskin ölçüsü' => $n('WheelSizeFront') ? (int)$n('WheelSizeFront') . ' düym' : '', 'Maksimal sürət' => $n('TopSpeedMPH') ? 'təxminən ' . (int)round($n('TopSpeedMPH') * 1.609 / 5) * 5 . ' km/saat' : '',
    'Zavodun şəhəri' => mb_convert_case($g('PlantCity'), MB_CASE_TITLE), 'ABŞ-da ilkin qiyməti' => $n('BasePrice') ? num((int)$n('BasePrice')) . ' dollardan' : ''], fn($x) => $x !== '');
  $s = $o = []; foreach (VIN_SAFE as $k => $t) { $x = $g($k); if ($x === 'Optional') $o[] = $t; elseif (in_array($x, ['Standard', 'Direct', 'Indirect'], true)) $s[] = $t; }
  return [$tech, array_filter(['Airbaglər' => implode(', ', $bag), 'Standart' => implode(', ', $s), 'Əlavə ola bilər' => implode(', ', $o)])];
}

/* ---------- Geri çağırışlar və şikayətlər (NHTSA, model və il üzrə; VIN göndərilmir) ---------- */
// Hissənin adı bununla başlayırsa => [başlıq, izah]. Dəqiq olan yuxarıdadır.
const RECALL = [
  'AIR BAGS:SENSOR'=>['Airbag sensoru','Yastıq qəzada açılmaya və ya yersiz açıla bilər.'],'AIR BAGS:SIDE'=>['Yan və pərdə yastıqları','Yandan zərbədə yastıq düzgün açılmaya bilər.'],'AIR BAGS'=>['Airbag','Qəzada yastıq düzgün açılmaya və ya zədə vura bilər.'],
  'SEAT BELTS'=>['Təhlükəsizlik kəməri','Kəmər qəzada adamı düzgün saxlamaya bilər.'],'SEATS'=>['Oturacaq','Oturacağın bərkidilməsində, söykənəcəyində və ya qızdırıcısında qüsur ola bilər.'],'CHILD SEAT'=>['Uşaq oturacağının bərkidilməsi','Uşaq oturacağı etibarlı bərkidilməyə bilər.'],
  'SERVICE BRAKES, HYDRAULIC:POWER ASSIST'=>['Əyləc gücləndiricisi','Pedal sərtləşə, dayanma yolu uzana bilər.'],'SERVICE BRAKES, HYDRAULIC:ANTILOCK'=>['ABS bloku','ABS işləməyə və ya blok nasaz ola bilər.'],'SERVICE BRAKES'=>['Əyləc','Əyləc zəif tuta, dayanma yolu uzana bilər.'],'PARKING BRAKE'=>['Əl əyləci','Əl əyləci və ya onun lampası düzgün işləməyə bilər.'],
  'STEERING:ELECTRIC'=>['Elektrik sükan gücləndiricisi','Sükan birdən ağırlaşa bilər.'],'STEERING'=>['Sükan','Sükanın idarəsi çətinləşə bilər.'],'SUSPENSION'=>['Asqı','Asqının hissəsi boşala və ya qırıla bilər.'],'TIRES'=>['Təkər və təzyiq sistemi','Təkər və ya onun təzyiq nəzarəti qüsurlu ola bilər.'],'WHEELS'=>['Təkər diski','Disk və ya bolt boşala bilər.'],
  'FUEL SYSTEM, GASOLINE:DELIVERY:FUEL PUMP'=>['Yanacaq nasosu','Maşın yolda sönə və ya işə düşməyə bilər.'],'FUEL SYSTEM, DIESEL:DELIVERY:FUEL PUMP'=>['Dizel yanacaq nasosu','Maşın yolda sönə və ya işə düşməyə bilər.'],'FUEL SYSTEM'=>['Yanacaq sistemi','Yanacaq sıza və ya maşın sönə bilər.'],
  'ENGINE AND ENGINE COOLING:COOLING'=>['Soyutma sistemi','Mühərrik qıza bilər.'],'ENGINE AND ENGINE COOLING:EXHAUST'=>['Egzoz sistemi','Egzoz və ya onun təmizləmə sistemi qüsurlu ola bilər.'],'ENGINE'=>['Mühərrik','Mühərrik sönə və ya zədələnə bilər.'],
  'POWER TRAIN:AUTOMATIC'=>['Avtomat sürət qutusu','Qutu səhv işləyə, maşın çəkməyə və ya P-də yerindən tərpənə bilər.'],'POWER TRAIN:MANUAL'=>['Mexaniki qutu və mufta','Mufta və ya qutu zədələnə bilər.'],'POWER TRAIN'=>['Transmissiya','Val və ya ötürücü hissə qırıla, maşın çəkməyə bilər.'],'VEHICLE SPEED CONTROL'=>['Qaz pedalı və sürət idarəsi','Maşın istəmədən sürətlənə və ya güc itirə bilər.'],
  'ELECTRICAL SYSTEM:PROPULSION'=>['Yüksək gərginlikli batareya','Batareya güc itirə, bəzi hallarda alışa bilər.'],'HYBRID PROPULSION'=>['Hibrid sistem','Maşın yolda güc itirə bilər.'],'ELECTRICAL SYSTEM:SOFTWARE'=>['Elektron blokun proqramı','Blok səhv işləyə bilər, adətən proqram yenilənir.'],'ELECTRICAL SYSTEM:ALTERNATOR'=>['Generator','Akkumulyator dolmaya, maşın sönə bilər.'],'ELECTRICAL SYSTEM:IGNITION'=>['Alışma açarı','Maşın yolda sönə və ya açar yerindən çıxa bilər.'],'ELECTRICAL SYSTEM:STARTER'=>['Starter','Maşın işə düşməyə, bəzi hallarda starter qıza bilər.'],'ELECTRICAL SYSTEM: INSTRUMENT'=>['Cihazlar paneli','Sürət və ya xəbərdarlıq lampası görünməyə bilər.'],'ELECTRICAL SYSTEM:ADAS'=>['Sürücü köməkçisinin proqramı','Köməkçi sistem səhv işləyə bilər.'],'ELECTRICAL SYSTEM'=>['Elektrik sistemi','Qısaqapanma və ya sistemlərin sönməsi mümkündür.'],
  'ELECTRONIC STABILITY'=>['Sürüşmə nəzarəti (ESP)','Sürüşkən yolda kömək etməyə bilər.'],'FORWARD COLLISION'=>['Toqquşmanın qarşısını alan sistem','Avtomatik əyləc işləməyə və ya yersiz işə düşə bilər.'],'BACK OVER'=>['Arxa kamera','Geri gedəndə görüntü çıxmaya bilər.'],'LANE DEPARTURE'=>['Zolaq köməyi','Sistem səhv işləyə bilər.'],
  'EXTERIOR LIGHTING'=>['Xarici işıqlar','Fara, stop və ya dönmə işığı düzgün işləməyə bilər.'],'VISIBILITY'=>['Şüşə, silən və görünüş','Şüşə, silən və ya lyuk düzgün işləməyə bilər.'],'LATCHES/LOCKS/LINKAGES:HOOD'=>['Kapotun kilidi','Kapot yolda açıla bilər.'],'LATCHES/LOCKS'=>['Qapı kilidi','Qapı yolda açıla və ya bağlanmaya bilər.'],'STRUCTURE'=>['Kuzov','Kuzovun hissəsi boşala və ya qopa bilər.'],'TRAILER HITCHES'=>['Qoşqu qarmağı','Qoşqunun bərkidilməsi və ya elektriki qüsurlu ola bilər.'],
  'EQUIPMENT:OTHER:LABELS'=>['Etiket məlumatı','Etiketdəki yük və ya təkər məlumatı səhvdir.'],'EQUIPMENT'=>['Əlavə avadanlıq','Avadanlığın bir hissəsi qüsurlu ola bilər.'],'COMMUNICATION'=>['Rabitə sistemi','Təcili zəng və ya rabitə işləməyə bilər.'],
];
// Şikayətlərdə hissə adları vergüllə birləşir, buna görə mətnin içində axtarılır
const COMPLAINT = ['ENGINE'=>'Mühərrik','ELECTRICAL SYSTEM'=>'Elektrik sistemi','POWER TRAIN'=>'Sürət qutusu və transmissiya','BRAKES'=>'Əyləc','STEERING'=>'Sükan','FUEL'=>'Yanacaq sistemi','VEHICLE SPEED CONTROL'=>'Sürət idarəsi','AIR BAGS'=>'Airbag','SUSPENSION'=>'Asqı','WHEELS'=>'Təkər diski','TIRES'=>'Təkər','VISIBILITY'=>'Şüşə və silənlər','EXTERIOR LIGHTING'=>'İşıqlar','STRUCTURE'=>'Kuzov','SEAT BELTS'=>'Kəmər','SEATS'=>'Oturacaq','FORWARD COLLISION'=>'Toqquşma sistemi','STABILITY CONTROL'=>'Sürüşmə nəzarəti','HYBRID'=>'Hibrid sistem','LATCHES'=>'Kilidlər'];
function recall_part(string $c): array { foreach (RECALL as $k => $x) if (stripos($c, $k) === 0) return $x; return ['Digər hissə', 'Təfərrüat üçün kampaniya nömrəsini rəsmi servisə de.']; }
/** Eyni hissənin çağırışları bir yerdə: [['t','d','n'=>[nömrə (il)],'stop','out'], …], ciddi olan öndə */
function recall_digest(array $rows): array {
  $o = []; foreach ($rows as $r) {
    [$t, $d] = recall_part((string)($r['Component'] ?? '')); $id = (string)($r['NHTSACampaignNumber'] ?? ''); if ($id === '') continue;
    $o[$t] ??= ['t' => $t, 'd' => $d, 'n' => [], 'stop' => false, 'out' => false]; $y = preg_match('~(\d{4})$~', (string)($r['ReportReceivedDate'] ?? ''), $m) ? " ({$m[1]})" : '';
    if (!in_array($id . $y, $o[$t]['n'], true)) $o[$t]['n'][] = $id . $y; $o[$t]['stop'] = $o[$t]['stop'] || !empty($r['parkIt']); $o[$t]['out'] = $o[$t]['out'] || !empty($r['parkOutSide']);
  }
  $o = array_values($o); usort($o, fn($a, $b) => [$b['stop'], $b['out']] <=> [$a['stop'], $a['out']]); return $o;
}
/** Cavab böyük ola bilər (MB-larla), ona görə JSON açılmır, yalnız hissə adları sayılır. */
function complaint_digest(string $body): ?array {
  if (!preg_match('/"results"\s*:\s*\[/', $body)) return null; $n = preg_match_all('/"components"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"/', $body, $m); $o = [];
  foreach ($m[1] as $c) foreach (COMPLAINT as $k => $t) if (str_contains($c, $k)) $o[$t] = ($o[$t] ?? 0) + 1;
  arsort($o); return ['n' => $n, 'top' => array_slice($o, 0, 5, true)];
}
/** Model və il üzrə çağırışlar və şikayətlər; 14 gün yadda qalır. Cavab gəlməyən hissə null olur. */
function vin_history(string $make, string $model, int $year): array {
  $key = substr(hash('sha256', mb_strtolower("$make|$model|$year")), 0, 40); $since = date('Y-m-d', strtotime('-14 days'));
  $v = q('SELECT v FROM cache WHERE k=? AND day>=?', [$key, $since])->fetchColumn(); if ($v) return json_decode($v, true);
  $p = http_build_query(['make' => $make, 'model' => $model, 'modelYear' => $year], '', '&', PHP_QUERY_RFC3986); $m = curl_multi_init(); $h = [];
  foreach (['recalls/recallsByVehicle', 'complaints/complaintsByVehicle'] as $u) { $c = curl_init("https://api.nhtsa.gov/$u?$p"); curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 8, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS]); curl_multi_add_handle($m, $c); $h[] = $c; }
  do { $st = curl_multi_exec($m, $run); if ($run) curl_multi_select($m, 1); } while ($run && $st === CURLM_OK);
  $r = json_decode((string)curl_multi_getcontent($h[0]), true)['results'] ?? null;
  $o = ['r' => is_array($r) ? recall_digest($r) : null, 'c' => complaint_digest((string)curl_multi_getcontent($h[1]))];
  if ($o['r'] !== null && $o['c'] !== null) { q('DELETE FROM cache WHERE k=? OR day<?', [$key, $since]); q('INSERT IGNORE INTO cache (k,v,day) VALUES (?,?,?)', [$key, json_encode($o, JSON_UNESCAPED_UNICODE), date('Y-m-d')]); }
  return $o;
}
