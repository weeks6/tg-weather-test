<?php

namespace App;

function formatWeatherMessage($data)
{
    if (is_string($data)) {
        $data = json_decode($data, true);
    }

    if (!is_array($data) || !isset($data['current'])) {
        return "Ошибка: некорректные данные о погоде.";
    }

    $current = $data['current'];
    $units   = isset($data['current_units']) ? $data['current_units'] : array();

    // Парсим время
    $time = isset($current['time']) ? date('d.m.Y, H:i', strtotime($current['time'])) : '—';
    $tz   = isset($data['timezone_abbreviation']) ? $data['timezone_abbreviation'] : '';

    // Формируем сообщение
    $message  = "Погода (" . $tz . ")\n\n";
    $message .= "Температура: " . $current['temperature_2m'] . " " . (isset($units['temperature_2m']) ? $units['temperature_2m'] : '°C') . "\n";
    $message .= "Влажность: " . $current['relative_humidity_2m'] . " " . (isset($units['relative_humidity_2m']) ? $units['relative_humidity_2m'] : '%') . "\n";
    $message .= "Осадки: " . $current['precipitation'] . " " . (isset($units['precipitation']) ? $units['precipitation'] : 'мм') . "\n";
    $message .= "Давление: " . $current['surface_pressure'] . " " . (isset($units['surface_pressure']) ? $units['surface_pressure'] : 'hPa') . "\n";
    $message .= "Высота: " . (isset($data['elevation']) ? $data['elevation'] : '—') . " м\n\n";
    $message .= "Данные на: " . $time . " " . $tz;

    return $message;
}
