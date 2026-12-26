<?php
// Bu faylı config.php adı ilə kopyala. config.php heç vaxt repoya düşməməlidir.
return [
  'url' => 'https://ustakod.radis.az',
  'dsn' => 'mysql:host=localhost;dbname=BAZA;charset=utf8mb4',
  'db_user' => '', 'db_pass' => '',
  'test' => true,               // true: sınaq zolağı görünür, axtarış sistemləri indeksləmir
  'telegram_token' => '',       // @BotFather-in verdiyi token
  'telegram_secret' => '',      // təsadüfi sətir
  'salt' => '',                 // təsadüfi sətir
  'admin_pass_hash' => '',      // password_hash() nəticəsi, /hesabat üçün (istifadəçi: admin)
];
