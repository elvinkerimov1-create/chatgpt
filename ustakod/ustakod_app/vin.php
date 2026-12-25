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
const VIN_VAG = ['Volkswagen'=>['1K'=>'Golf 5, Golf 6 və ya Jetta 5','5K'=>'Golf 6','AU'=>'Golf 7','3B'=>'Passat B5','3C'=>'Passat B6 və ya B7','3G'=>'Passat B8','5N'=>'Tiguan','7L'=>'Touareg','7P'=>'Touareg','9N'=>'Polo','6R'=>'Polo','2K'=>'Caddy'],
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
  $eng = []; $l = (float)$g('DisplacementL'); if ($l > 0) $eng[] = number_format($l, 1, '.', '') . ' litr';
  if ((int)$g('EngineCylinders') > 0) $eng[] = (int)$g('EngineCylinders') . ' silindr'; if (strcasecmp($g('Turbo'), 'Yes') === 0) $eng[] = 'turbo';
  $hp = (int)round((float)$g('EngineHP')); $land = vin_az('PlantCountry', $g('PlantCountry')); $reg = vin_prefix(VIN_LAND, $v);
  $rows = array_filter(['Marka' => $make, 'Model' => $model, 'Buraxılış ili' => $year ? $year . ($sure ? '' : ' (dəqiq deyil)') : null, 'Komplektasiya' => trim((string)preg_replace('/\s*\(.*?\)/', '', $g('Trim'))),
    'Kuzov' => vin_az('BodyClass', $g('BodyClass')), 'Mühərrik' => implode(', ', $eng), 'Gücü' => $hp ? "$hp at gücü" : null, 'Yanacaq' => vin_az('FuelTypePrimary', $g('FuelTypePrimary')), 'Hibrid və ya elektrik' => vin_az('ElectrificationLevel', $g('ElectrificationLevel')),
    'Ötürücü' => vin_az('DriveType', $g('DriveType')), 'Sürət qutusu' => vin_az('TransmissionStyle', $g('TransmissionStyle')), $land ? 'İstehsal ölkəsi' : 'İstehsalçının ölkəsi' => $land ?? $reg], fn($x) => $x !== null && $x !== '');
  $slug = null; foreach (VIN_BRAND as $s => $n) if (in_array($make, $n, true)) $slug = $s;
  return ['make' => $make, 'model' => $model, 'year' => $year, 'sure' => $sure, 'known' => $known, 'slug' => $slug, 'rows' => $rows, 'warn' => $us && !vin_check($v)];
}
