<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Config/EnvFile.php';
require_once __DIR__ . '/src/Http/ApiException.php';
require_once __DIR__ . '/src/Http/HttpClient.php';
require_once __DIR__ . '/src/Weather/City.php';
require_once __DIR__ . '/src/Weather/DayForecast.php';
require_once __DIR__ . '/src/Weather/CurrentWeather.php';
require_once __DIR__ . '/src/Weather/WeatherClient.php';
require_once __DIR__ . '/src/Weather/WeatherFormatter.php';
require_once __DIR__ . '/src/Telegram/TelegramClient.php';

$env = new src\Config\EnvFile(__DIR__ . '/.env');
$token = $env->get('TELEGRAM_TOKEN');
if ($token === '') {
    echo 'впиши токен бота' . PHP_EOL;
    exit(1);
}

$http = new src\Http\HttpClient();

$telegram = new src\Telegram\TelegramClient($http, $token);
echo 'Бот: @' . $telegram->getBotName() . PHP_EOL;