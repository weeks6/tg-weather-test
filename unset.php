<?php

require_once __DIR__ . '/vendor/autoload.php';

$env = parse_ini_file('.env');

$bot_api_key  = $env['TG_BOT_HTTP_KEY'];
$bot_username = $env['TG_BOT_NAME'];

try {
    // Create Telegram API object
    $telegram = new Longman\TelegramBot\Telegram($bot_api_key, $bot_username);

    // Unset / delete the webhook
    $result = $telegram->deleteWebhook();

    echo $result->getDescription();
} catch (Longman\TelegramBot\Exception\TelegramException $e) {
    echo $e->getMessage();
}
