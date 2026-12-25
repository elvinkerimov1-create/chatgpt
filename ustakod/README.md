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
