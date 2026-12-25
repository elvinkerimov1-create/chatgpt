# UstaKod

Maşının xəta kodları, panel lampaları və əlamətləri üçün Azərbaycan dilində köməkçi. PHP 8.2 + MySQL, kitabxanasız.

- `public/` saytın kök qovluğu (`ustakod.radis.az/`), `ustakod_app/` onun yanında, vebdən kənarda.
- VIN oxuma: `ustakod_app/vin.php` (NHTSA vPIC, VIN saxlanmır)
- Məzmun: `ustakod_app/codes.txt` (ən çox rast gəlinən 108 kod), `codes-extra.txt` (`tools/gen_codes.py` yaradır), `lamps.txt`, `symptoms.txt`, `brands.txt` (markaya aid kodlar), `notes.txt` (ümumi kodun ayrı markadakı xüsusiyyəti).
- Quraşdırma: `config.example.php` → `config.php`, sonra `php ustakod_app/setup.php`. Telegram tokeni əlavə olunanda `setup.php` yenidən işə salınır.
- Gündə bir dəfə: `php ustakod_app/cron.php`.
- Test: `php ustakod/tests/test.php`.
- `test => false` edəndə sınaq zolağı və `noindex` götürülür. Əvvəl mətnləri usta yoxlamalıdır.
