<?php

namespace App;

function getWeather($location)
{
    $loc = getAvailableLocations()[$location];

    if (!$loc) {
        return 'Не можем получить погоду в этом городе...';
    }

    return request("https://api.open-meteo.com/v1/forecast", [
        'latitude' => $loc['lat'],
        'longitude' => $loc['lng'],
        'current' => 'temperature_2m,precipitation,relative_humidity_2m,surface_pressure,rain,snowfall,showers',
        'timezone' => 'auto'
    ]);
}
