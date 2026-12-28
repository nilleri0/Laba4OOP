<?php

declare(strict_types=1);

namespace src\Weather;

use src\Http\ApiException;
use src\Http\HttpClient;

class WeatherClient
{
    private const CITY_URL = 'https://geocoding-api.open-meteo.com/v1/search';

    private const WEATHER_URL = 'https://api.open-meteo.com/v1/forecast';

    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    public function findCity(string $name): ?City
    {
        $data = $this->request(self::CITY_URL, ['name' => $name, 'count' => 1, 'language' => 'ru']);
        $found = $data['results'][0] ?? null;
        if ($found === null) {
            return null;
        }
        return new City(
            $found['name'],
            $found['admin1'] ?? $found['country'] ?? '',
            (float) $found['latitude'],
            (float) $found['longitude']
        );
    }

    /**
     * @throws ApiException
     */
    public function getCurrent(City $city): CurrentWeather
    {
        $data = $this->requestWeather($city, [
            'current' => 'temperature_2m,apparent_temperature,wind_speed_10m,weather_code',
        ]);
        $current = $data['current'] ?? throw new ApiException('В ответе нет погоды.');
        return new CurrentWeather(
            (float) $current['temperature_2m'],
            (float) $current['apparent_temperature'],
            (float) $current['wind_speed_10m'],
            (int) $current['weather_code']
        );
    }

    private function requestWeather(City $city, array $parameters): array
    {
        $parameters['latitude'] = $city->getLatitude();
        $parameters['longitude'] = $city->getLongitude();
        $parameters['timezone'] = 'auto';
        $parameters['wind_speed_unit'] = 'ms';
        return $this->request(self::WEATHER_URL, $parameters);
    }

    private function request(string $url, array $parameters): array
    {
        $data = $this->http->get($url, $parameters);
        if (isset($data['error'])) {
            throw new ApiException('Ошибка сервиса погоды: ' . ($data['reason'] ?? 'неизвестно'));
        }
        return $data;
    }
}