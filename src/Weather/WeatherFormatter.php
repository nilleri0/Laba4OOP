<?php

declare(strict_types=1);

namespace src\Weather;

class WeatherFormatter
{
    private const DAYS = ['вс', 'пн', 'вт', 'ср', 'чт', 'пт', 'сб'];

    private const DESCRIPTIONS = [
        0 => 'ясно',
        1 => 'малооблачно',
        2 => 'облачно с прояснениями',
        3 => 'пасмурно',
        45 => 'туман',
        48 => 'туман с изморозью',
        51 => 'слабая морось',
        53 => 'морось',
        55 => 'сильная морось',
        56 => 'ледяная морось',
        57 => 'ледяная морось',
        61 => 'небольшой дождь',
        63 => 'дождь',
        65 => 'сильный дождь',
        66 => 'ледяной дождь',
        67 => 'ледяной дождь',
        71 => 'небольшой снег',
        73 => 'снег',
        75 => 'сильный снег',
        77 => 'снежная крупа',
        80 => 'небольшой ливень',
        81 => 'ливень',
        82 => 'сильный ливень',
        85 => 'снегопад',
        86 => 'сильный снегопад',
        95 => 'гроза',
        96 => 'гроза с градом',
        99 => 'гроза с градом',
    ];

    public function formatCurrent(City $city, CurrentWeather $weather): string
    {
        $lines = [
            $city->getTitle(),
            $this->temperature($weather->getTemperature()) . ', ' . $this->description($weather->getCode()),
            'Ощущается как ' . $this->temperature($weather->getFeelsLike()),
            'Ветер ' . round($weather->getWind()) . ' м/с',
        ];
        return implode("\n", $lines);
    }

    public function formatTomorrow(City $city, DayForecast $day): string
    {
        $lines = [
            $city->getTitle() . ', завтра',
            $this->range($day) . ', ' . $this->description($day->getCode()),
            'Ветер до ' . round($day->getWind()) . ' м/с',
        ];
        return implode("\n", $lines);
    }

    public function formatWeek(City $city, array $days): string
    {
        $lines = [$city->getTitle() . ', 7 дней', ''];
        foreach ($days as $day) {
            $time = strtotime($day->getDate());
            $dayName = self::DAYS[(int) date('w', $time)];
            $lines[] = $dayName . ' ' . date('d.m', $time) . ': '
                . $this->range($day) . ', ' . $this->description($day->getCode());
        }
        return implode("\n", $lines);
    }

    private function range(DayForecast $day): string
    {
        return 'от ' . $this->temperature($day->getMinimum()) . ' до ' . $this->temperature($day->getMaximum());
    }

    private function temperature(float $degrees): string
    {
        $rounded = (int) round($degrees);
        return ($rounded > 0 ? '+' : '') . $rounded . '°';
    }

    private function description(int $code): string
    {
        return self::DESCRIPTIONS[$code] ?? 'нет описания';
    }
}