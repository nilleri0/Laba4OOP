<?php

declare(strict_types=1);

namespace src\Weather;

class DayForecast
{
    private string $date;

    private float $minimum;

    private float $maximum;

    private float $wind;

    private int $code;

    public function __construct(string $date, float $minimum, float $maximum, float $wind, int $code)
    {
        $this->date = $date;
        $this->minimum = $minimum;
        $this->maximum = $maximum;
        $this->wind = $wind;
        $this->code = $code;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getMinimum(): float
    {
        return $this->minimum;
    }

    public function getMaximum(): float
    {
        return $this->maximum;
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