<?php
// Load composer
require __DIR__ . '/vendor/autoload.php';


$env = parse_ini_file('.env');

$bot_api_key  = $env['TG_BOT_HTTP_KEY'];
$bot_username = $env['TG_BOT_NAME'];

$hook_url = $env['TG_HOOK_URL'];;

try {
    // Create Telegram API object
    $telegram = new Longman\TelegramBot\Telegram($bot_api_key, $bot_username);

    // Set webhook
    $result = $telegram->setWebhook($hook_url);
    if ($result->isOk()) {
        echo $result->getDescription();
    }
} catch (Longman\TelegramBot\Exception\TelegramException $e) {
    // log telegram errors
    echo $e->getMessage();
}
