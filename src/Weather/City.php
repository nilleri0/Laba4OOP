<?php

declare(strict_types=1);

namespace src\Weather;
class City
{
    private string $name;

    private string $region;

    private float $latitude;

    private float $longitude;

    public function __construct(string $name, string $region, float $latitude, float $longitude)
    {
        $this->name = $name;
        $this->region = $region;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
    }

    public function getTitle(): string
    {
        if ($this->region === '' || $this->region === $this->name) {
            return $this->name;
        }
        return "{$this->name}, {$this->region}";
    }

    public function getLatitude(): float
    {
        return $this->latitude;
    }

    public function getLongitude(): float
    {
        return $this->longitude;
    }
}