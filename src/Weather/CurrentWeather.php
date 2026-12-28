<?php

declare(strict_types=1);

namespace src\Weather;

class CurrentWeather
{
    private float $temperature;

    private float $feelsLike;

    private float $wind;

    private int $code;

    public function __construct(float $temperature, float $feelsLike, float $wind, int $code)
    {
        $this->temperature = $temperature;
        $this->feelsLike = $feelsLike;
        $this->wind = $wind;
        $this->code = $code;
    }

    public function getTemperature(): float
    {
        return $this->temperature;
    }

    public function getFeelsLike(): float
    {
        return $this->feelsLike;
    }

    public function getWind(): float
    {
        return $this->wind;
    }

    public function getCode(): int
    {
        return $this->code;
    }
}