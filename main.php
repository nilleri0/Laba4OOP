<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Config/EnvFile.php';
require_once __DIR__ . '/src/Http/ApiException.php';
require_once __DIR__ . '/src/Http/HttpClient.php';


$env = new src\Config\EnvFile(__DIR__ . '/.env');
$token = $env->get('TELEGRAM_TOKEN');
if ($token === '') {
    echo 'впиши токен бота' . PHP_EOL;
    exit(1);
}

$http = new src\Http\HttpClient();

$answer = $http->get('https://api.open-meteo.com/v1/forecast', [
    'latitude' => 59.57,
    'longitude' => 30.31,
    'current' => 'temperature_2m',
]);
echo 'Температура: ' . $answer['current']['temperature_2m'] . PHP_EOL;