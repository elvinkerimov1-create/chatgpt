# UstaKod

Maşının xəta kodları, panel lampaları və əlamətləri üçün Azərbaycan dilində köməkçi. PHP 8.2 + MySQL, kitabxanasız.

- `public/` saytın kök qovluğu (`ustakod.radis.az/`), `ustakod_app/` onun yanında, vebdən kənarda.
- VIN oxuma: `ustakod_app/vin.php` (NHTSA vPIC, VIN saxlanmır)
- Məzmun: `ustakod_app/codes.txt` (ən çox rast gəlinən 108 kod), `codes-extra.txt` (`tools/gen_codes.py` yaradır), `lamps.txt`, `symptoms.txt`, `brands.txt` (markaya aid kodlar), `notes.txt` (ümumi kodun ayrı markadakı xüsusiyyəti).
- Quraşdırma: `config.example.php` → `config.php`, sonra `php ustakod_app/setup.php`. Telegram tokeni əlavə olunanda `setup.php` yenidən işə salınır.
- Gündə bir dəfə: `php ustakod_app/cron.php`.
- Test: `php ustakod/tests/test.php`.
- `test => false` edəndə sınaq zolağı və `noindex` götürülür. Əvvəl mətnləri usta yoxlamalıdır.

## Alətlər (`tools.php`)

- `/analiz`: lampa, əlamət və kodları birləşdirir. Birgə qaydalar `combos.txt`-dədir (format faylın başındadır). VIN ünvana düşmür.
- `/almadan`: alıcının yoxlama siyahısı (`BUY`), modelin geri çağırışları və şikayətləri.
- `/xerc`: xərc dəftəri, `expenses` cədvəli. Sərfiyyat tam bakdan tam baka hesablanır.
- `/gomruk`: təxmini gömrük xərci. Dərəcə dəyişəndə `customs()` və `CUSTOMS_DATE` yenilənməlidir. İl dəyişəndə səhifə özü xəbərdarlıq göstərir.
  Yoxlanan mənbələr: rüsum və ƏDV (prayk.com, finex.az, xeber.azeri.net), aksiz (Vergi Məcəlləsi 190, marja.az, banker.az, oxu.az), yığım (customs.gov.az, NK 168), 10 il həddi (NK 94, 29.03.2023). Elektromobil hesablanmır: ƏDV haqqında mənbələr fərqlidir.

## Sürücü köməkçisi (`care.php`)

- `/yolda` (təcili addımlar, `ROAD`), `/park` (yer yalnız telefonda), `/xatirlat` (`REM`), `/servis` və açıq link `/s/{kod}` (qiymətsiz, noindex).
- Bir neçə maşın: `cars.owner` əsas maşının id-sidir. Giriş, Telegram, push və şəhər əsas maşındadır, o silinəndə növbətiyə keçir.
- Hava: Open-Meteo, açarsız. Pulsuz istifadə yalnız qeyri-kommersiya üçündür, saytda reklam və ya ödəniş olsa, ödənişli plan lazımdır. Hədlər `wx_alerts()`-dədir.
- Server planı: `cron.php` hər səhər, `cron.php hava` hər axşam.
- İnternetsiz rejim `sw.js`-dədir. Şəxsi səhifələr saxlanılmır. Quruluş dəyişəndə `C` adını artır.

## Sürüş rejimi (`drive.php`, `public/surus.js`)

- `/surus` səhifəsi kamera siyahısını bütöv yükləyir, məsafəni telefonda hesablayır. Sürücünün yeri serverə getmir.
- Kameranı sürücülər əlavə edir. Son 7 səsdə fərq `CAM_MIN` olanda hamıya görünür. 150 m içində və eyni istiqamətdə olan qeydlər birləşir.
- `cron.php kamera` ayda bir OpenStreetMap-dən (ODbL) yeniləyir. Mənbə linki `/surus`-da qalmalıdır. Kameradakı `maxspeed` çox vaxt köhnədir, yalnız yolun `maxspeed`-i ilə eyni olanda götürülür (`osm_lim`). Birtərəfli yolda istiqamət yoldan götürülür, qalanında -1 (hər iki tərəf).
- Başqa saytın bazası sahibinin yazılı icazəsi olmadan əlavə edilmir.
- Xəritə: Leaflet 1.9.4 (BSD-2, `public/leaflet.*`), yalnız "Xəritə" basanda yüklənir. Fon `tile.openstreetmap.org`-dandır: az istifadə üçündür, istifadəçi çoxalanda başqa xidmətə keçmək lazımdır. İnternetsiz üçün fon əvvəlcədən yüklənmir, qaydaları qadağan edir.
- Yol: `route()` FOSSGIS OSRM (`routing.openstreetmap.de`), ünvan: `places()` Nominatim. Pulsuz, saytın cəmi saniyədə 1 sorğu (`calm_get`), yazdıqca avtomatik axtarış olmaz (https://operations.osmfoundation.org/policies/nominatim/). Yoldakı kameraları `surus.js`-də `onRoad()` sayır.
