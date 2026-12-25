<?php // php setup.php : cədvəlləri qurur, token varsa Telegram botunu qoşur.
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/lib.php';
install(); vapid(); echo "Baza hazırdır\n";
if (($argv[1] ?? '') === 'link') { $k = bin2hex(random_bytes(20)); setting('setup_key', hash('sha256', $k)); exit(cfg('url') . "/qosul/$k\n"); }
if (tg_token() === '') exit("Telegram tokeni hələ yoxdur\n");
echo tg_connect(tg_token()) ?? 'Bot qoşuldu: @' . setting('bot'), "\n";
