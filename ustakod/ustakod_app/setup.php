<?php // php setup.php : cədvəlləri qurur, token varsa Telegram botunu qoşur.
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/lib.php';
install(); vapid(); echo "Baza hazırdır\n";
if (!cfg('telegram_token')) exit("Telegram tokeni hələ yoxdur\n");
$me = tg('getMe'); if (!($me['ok'] ?? false)) exit("Telegram tokeni qəbul olunmadı\n");
$w = tg('setWebhook', ['url' => cfg('url') . '/api/telegram', 'secret_token' => cfg('telegram_secret'), 'allowed_updates' => ['message']]);
if (!($w['ok'] ?? false)) exit("Webhook qurulmadı\n");
setting('bot', $me['result']['username']); echo 'Bot qoşuldu: @' . $me['result']['username'] . "\n";
