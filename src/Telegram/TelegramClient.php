<?php

declare(strict_types=1);

namespace src\Telegram;

use src\Http\ApiException;
use src\Http\HttpClient;

class TelegramClient
{
    private const WAIT_SECONDS = 25;

    private HttpClient $http;

    private string $token;

    private int $nextUpdate = 0;

    public function __construct(HttpClient $http, string $token)
    {
        $this->http = $http;
        $this->token = $token;
    }

    public function getBotName(): string
    {
        return $this->request('getMe', [])['username'];
    }

    public function getMessages(): array
    {
        $updates = $this->request('getUpdates', [
            'offset' => $this->nextUpdate,
            'timeout' => self::WAIT_SECONDS,
            'allowed_updates' => ['message'],
        ]);

        $messages = [];
        foreach ($updates as $update) {
            $this->nextUpdate = $update['update_id'] + 1;
            if (isset($update['message'])) {
                $messages[] = $update['message'];
            }
        }
        return $messages;
    }


    public function sendMessage(int $chatId, string $text, array $buttons): void
    {
        $this->request('sendMessage', [
            'chat_id' => $chatId,
            'text' => $text,
            'reply_markup' => ['keyboard' => $buttons, 'resize_keyboard' => true],
        ]);
    }

    private function request(string $method, array $data): mixed
    {
        $url = "https://api.telegram.org/bot{$this->token}/{$method}";
        $response = $this->http->post($url, $data, self::WAIT_SECONDS + 10);
        if (($response['ok'] ?? false) !== true) {
            throw new ApiException('Ошибка Telegram: ' . ($response['description'] ?? 'неизвестно'));
        }
        return $response['result'];
    }
}