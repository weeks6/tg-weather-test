<?php

namespace Longman\TelegramBot\Commands\SystemCommands;

use Longman\TelegramBot\Commands\SystemCommand;
use Longman\TelegramBot\Request;

use App;

class CallbackqueryCommand extends SystemCommand
{
    protected $name = 'weather_callback';
    protected $description = 'Handle inline button presses';
    protected $version = '1.0.0';

    private function sendErrorMessage($id)
    {
        Request::sendMessage([
            'chat_id' => $id,
            'text'    => 'Не получилось узнать погоду :(',
        ]);
    }

    public function execute()
    {
        $callback_query = $this->getCallbackQuery();
        $callback_data  = $callback_query->getData();
        $chat_id = $callback_query->getMessage()->getChat()->getId();

        if (strpos($callback_data, 'weather_') != 0) {
            return $this->sendErrorMessage($chat_id);
        }

        $result = App\getWeather(substr($callback_data, strlen("weather_")));

        if (!$result) {
            return $this->sendErrorMessage($chat_id);
        }

        return Request::sendMessage([
            'chat_id' => $chat_id,
            'text' => App\formatWeatherMessage($result),
        ]);
    }
}
