<?php

namespace Longman\TelegramBot\Commands\UserCommands;

use Longman\TelegramBot\Commands\UserCommand;
use Longman\TelegramBot\Entities\InlineKeyboard;
use Longman\TelegramBot\Request;

use App;

class WeatherCommand extends UserCommand
{
    protected $name = 'weather';
    protected $description = 'Show city options for weather';
    protected $usage = '/weather';
    protected $version = '1.0.0';

    protected $labels = [
        'berlin' => 'Берлин',
        'moscow' => 'Москва',
        'st-petersburg' => 'Санкт-Петербург',
        'rome' => 'Рим',
        'amsterdam' => 'Амстердам',
        'london' => 'Лондон',
        'new-york' => 'Нью-Йорк',
        'los-angeles' => 'Лос-Анджелес, Калифорния',
        'austin' => 'Остин, Техас',
        'tokyo' => 'Токио',
    ];

    public function execute()
    {
        $message = $this->getMessage();
        $chat_id = $message->getChat()->getId();

        $keyboard_buttons = [];
        foreach (array_keys(\App\getAvailableLocations()) as $city) {
            $keyboard_buttons[] = [
                ['text' => $this->labels[$city], 'callback_data' => 'weather_' . $city]
            ];
        }

        $keyboard = new InlineKeyboard(...$keyboard_buttons);

        $data = [
            'chat_id' => $chat_id,
            'text'    => 'Выберите город:',
            'reply_markup' => $keyboard
        ];

        return Request::sendMessage($data);
    }
}
