<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Config/EnvFile.php';

$env = new src\Config\EnvFile(__DIR__ . '/.env');
$token = $env->get('TELEGRAM_TOKEN');
if ($token === '') {
    echo 'впиши токен бота' . PHP_EOL;
    exit(1);
}

echo 'Токен найден' . PHP_EOL;