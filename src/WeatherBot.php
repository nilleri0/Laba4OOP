<?php

declare(strict_types=1);

namespace src;

use src\Http\ApiException;
use src\Telegram\TelegramClient;
use src\Weather\City;
use src\Weather\WeatherClient;
use src\Weather\WeatherFormatter;

class WeatherBot
{
    private const BUTTONS = [
        ['Санкт-Петербург', 'Москва'],
        ['Казань', 'Сочи'],
        ['Сейчас', 'Завтра', 'Неделя'],
    ];

    private const BUTTON_COMMANDS = [
        'Сейчас' => '/now',
        'Завтра' => '/tomorrow',
        'Неделя' => '/week',
    ];

    private const HELP = "Выбери город кнопкой или напиши его название.\n\n"
    . "/now <город> - погода сейчас\n"
    . "/tomorrow - прогноз на завтра\n"
    . "/week - прогноз на 7 дней\n"
    . "/help - список команд\n";

    private TelegramClient $telegram;

    private WeatherClient $weather;

    private WeatherFormatter $formatter;

    private array $cities = [];

    public function __construct(TelegramClient $telegram, WeatherClient $weather, WeatherFormatter $formatter)
    {
        $this->telegram = $telegram;
        $this->weather = $weather;
        $this->formatter = $formatter;
    }

    public function run(): void
    {
        try {
            echo 'Бот запущен: @' . $this->telegram->getBotName() . PHP_EOL;
        } catch (ApiException $exception) {
            echo $exception->getMessage() . PHP_EOL;
            return;
        }

        while (true) {
            try {
                $messages = $this->telegram->getMessages();
            } catch (ApiException $exception) {
                echo $exception->getMessage() . PHP_EOL;
                sleep(3);
                continue;
            }
            foreach ($messages as $message) {
                $this->reply($message);
            }
        }
    }

    private function reply(array $message): void
    {
        $chatId = $message['chat']['id'];
        try {
            $answer = $this->createAnswer($chatId, trim($message['text'] ?? ''));
        } catch (ApiException $exception) {
            echo $exception->getMessage() . PHP_EOL;
            $answer = 'Не получилось узнать погоду. Попробуй позже.';
        }

        try {
            $this->telegram->sendMessage($chatId, $answer, self::BUTTONS);
        } catch (ApiException $exception) {
            echo $exception->getMessage() . PHP_EOL;
        }
    }

    private function createAnswer(int $chatId, string $text): string
    {
        $text = self::BUTTON_COMMANDS[$text] ?? $text;

        if ($text === '') {
            return 'Я понимаю только текст. Напиши название города.';
        }

        if ($text[0] !== '/') {
            $text = '/now ' . $text;
        }

        $parts = explode(' ', $text, 2);
        $command = explode('@', $parts[0])[0];
        $cityName = trim($parts[1] ?? '');

        return match ($command) {
            '/start', '/help' => self::HELP,
            '/now', '/tomorrow', '/week' => $this->createWeatherAnswer($chatId, $command, $cityName),
            default => 'Такой команды нет. Список команд: /help',
        };
    }

    private function createWeatherAnswer(int $chatId, string $command, string $cityName): string
    {
        if ($cityName !== '') {
            $city = $this->weather->findCity($cityName);
            if ($city === null) {
                return "Город «{$cityName}» не найден. Проверь название.";
            }
            $this->cities[$chatId] = $city;
        }

        $city = $this->cities[$chatId] ?? null;
        if ($city === null) {
            return 'Сначала выбери город кнопкой или напиши его название.';
        }
        if ($command === '/tomorrow') {
            return $this->formatter->formatTomorrow($city, $this->weather->getWeek($city)[1]);
        }
        if ($command === '/week') {
            return $this->formatter->formatWeek($city, $this->weather->getWeek($city));
        }

        return $this->formatter->formatCurrent($city, $this->weather->getCurrent($city));
    }
}