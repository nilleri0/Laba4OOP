<?php

namespace Config;

namespace src\Config;

class EnvFile
{
    private array $values = [];

    public function __construct(string $path)
    {
        if (is_file($path)) {
            $this->values = parse_ini_file($path, false, INI_SCANNER_RAW) ?: [];
        }
    }

    public function get(string $name): string
    {
        return trim($this->values[$name] ?? '');
    }
}