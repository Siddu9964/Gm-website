<?php

declare(strict_types=1);

namespace GM\Framework\Gateway;

use GM\Framework\Contracts\TransportInterface;

/**
 * Central Microservice Registry resolving service base URLs, kernel classes, and transport drivers.
 */
final class ServiceRegistry
{
    /** @var array<string, mixed>|null */
    private static ?array $configCache = null;

    /**
     * @return array<string, mixed>
     */
    public static function config(): array
    {
        if (self::$configCache === null) {
            $path = GMW_ROOT . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'services.php';
            self::$configCache = is_file($path) ? (array) require $path : [];
        }
        return self::$configCache;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function services(): array
    {
        $cfg = self::config();
        return is_array($cfg['services'] ?? null) ? $cfg['services'] : [];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function get(string $serviceName): ?array
    {
        $services = self::services();
        return $services[$serviceName] ?? null;
    }

    public static function transportMode(): string
    {
        $runtime = getenv('GM_SERVICE_TRANSPORT');
        if ($runtime !== false && $runtime !== '') {
            return strtolower((string) $runtime) === 'http' ? 'http' : 'in_process';
        }
        $cfg = self::config();
        $mode = strtolower((string) ($cfg['transport'] ?? 'in_process'));
        return $mode === 'http' ? 'http' : 'in_process';
    }

    public static function createTransport(?string $forceMode = null): TransportInterface
    {
        $mode = $forceMode ?? self::transportMode();
        if ($mode === 'http') {
            $cfg = self::config();
            $timeoutMs = (int) ($cfg['gateway']['timeout_ms'] ?? 3000);
            return new HttpTransport(self::services(), $timeoutMs);
        }
        return new InProcessTransport(self::services());
    }
}

