<?php

declare(strict_types=1);

namespace GM\Framework\Database;

/**
 * Loads MySQL and service environment settings from local .env or sibling GM_HMS/config/.env.
 */
final class EnvLoader
{
    /** @var array<string, string>|null */
    private static ?array $cache = null;

    /**
     * @return array<string, string>
     */
    public static function load(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $env = [
            'DB_HOST' => self::envOrDefault('DB_HOST', '127.0.0.1'),
            'DB_PORT' => self::envOrDefault('DB_PORT', '3306'),
            'DB_USERNAME' => self::envOrDefault('DB_USERNAME', 'root'),
            'DB_PASSWORD' => self::envOrDefault('DB_PASSWORD', ''),
            'DB_CHARSET' => self::envOrDefault('DB_CHARSET', 'utf8mb4'),
            'DB_NAME_NAGARABHAVI' => self::envOrDefault('DB_NAME_NAGARABHAVI', 'hmsci'),
            'DB_NAME_BASAVESHWARANAGAR' => self::envOrDefault('DB_NAME_BASAVESHWARANAGAR', 'hmsc_basaveshwranagara'),
            'GM_SERVICE_TRANSPORT' => self::envOrDefault('GM_SERVICE_TRANSPORT', 'in_process'),
        ];

        $candidates = [
            GMW_ROOT . DIRECTORY_SEPARATOR . '.env',
            GMW_ROOT . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env',
            HMS_ROOT . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env',
            HMS_ROOT . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env.example',
        ];

        foreach ($candidates as $path) {
            if (!is_file($path) || !is_readable($path)) {
                continue;
            }
            $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (!is_array($lines)) {
                continue;
            }
            foreach ($lines as $rawLine) {
                $line = trim($rawLine);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$key, $val] = explode('=', $line, 2);
                $key = trim($key);
                $val = trim($val);
                if (
                    (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                    (str_starts_with($val, "'") && str_ends_with($val, "'"))
                ) {
                    $val = substr($val, 1, -1);
                }
                if ($key !== '' && getenv($key) === false) {
                    $env[$key] = $val;
                }
            }
            break;
        }

        // Always allow explicit runtime process environment variables to take precedence
        foreach (array_keys($env) as $k) {
            $runtime = getenv($k);
            if ($runtime !== false && $runtime !== '') {
                $env[$k] = (string) $runtime;
            }
        }

        self::$cache = $env;
        return $env;
    }

    public static function get(string $key, string $default = ''): string
    {
        $runtime = getenv($key);
        if ($runtime !== false && $runtime !== '') {
            return (string) $runtime;
        }
        $all = self::load();
        return $all[$key] ?? $default;
    }

    private static function envOrDefault(string $key, string $default): string
    {
        $val = getenv($key);
        return $val !== false ? (string) $val : $default;
    }
}

