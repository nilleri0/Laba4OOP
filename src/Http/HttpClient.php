<?php

declare(strict_types=1);

namespace src\Http;

class HttpClient
{
    public function post(string $url, array $data = [], int $timeout = 15): array
    {
        return $this->send($url, [
            'method' => 'POST',
            'header' => 'Content-Type: application/json',
            'content' => json_encode($data),
            'timeout' => $timeout,
        ]);
    }

    public function get(string $url, array $parameters): array
    {
        return $this->send($url . '?' . http_build_query($parameters), ['method' => 'GET', 'timeout' => 15]);
    }

    private function send(string $url, array $options): array
    {
        $options['ignore_errors'] = true;
        $response = @file_get_contents($url, false, stream_context_create(['http' => $options]));
        if ($response === false) {
            throw new ApiException('Сервис не отвечает');
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            throw new ApiException('Сервис прислал не понятный ответ');
        }
        return $data;
    }
}