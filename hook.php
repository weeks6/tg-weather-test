<?php
require __DIR__ . '/vendor/autoload.php';

$env = parse_ini_file('.env');

$bot_api_key  = $env['TG_BOT_HTTP_KEY'];
$bot_username = $env['TG_BOT_NAME'];

try {
    $telegram = new Longman\TelegramBot\Telegram($bot_api_key, $bot_username);
    $telegram->addCommandsPaths([__DIR__ . '/src/commands']);

    $telegram->handle();
} catch (Longman\TelegramBot\Exception\TelegramException $e) {
    echo $e->getMessage();
}
