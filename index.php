<?php

require __DIR__ . '/vendor/autoload.php';

use function App\getWeather;

echo getWeather('moscow');
