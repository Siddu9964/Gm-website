<?php

declare(strict_types=1);

namespace GM\Framework\Database;

use GM\Shared\Helpers\BranchHelper;
use PDO;
use Throwable;

/**
 * Multi-branch PDO MySQL Connection Manager supporting Nagarabhavi (hmsci)
 * and Basaveshwaranagar (hmsc_basaveshwranagara) with graceful offline detection.
 */
final class ConnectionManager
{
    /** @var array<string, PDO> */
    private static array $connections = [];

    /** @var array<string, bool> */
    private static array $offlineDatabases = [];

    private static function probeCachePath(string $host, int $port): string
    {
        $dir = GMW_ROOT . DIRECTORY_SEPARATOR . 'storage';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $safeHost = preg_replace('/[^a-zA-Z0-9._-]/', '_', $host) ?: 'localhost';
        return $dir . DIRECTORY_SEPARATOR . "db_probe_{$safeHost}_{$port}.json";
    }

    private static function isPortReachable(string $host, int $port): bool
    {
        $cacheFile = self::probeCachePath($host, $port);
        if (is_file($cacheFile)) {
            $raw = @file_get_contents($cacheFile);
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded) && isset($decoded['offline_until']) && time() < (int) $decoded['offline_until']) {
                return false;
            }
        }

        $fp = @fsockopen($host, $port, $errno, $errstr, 0.25);
        if ($fp !== false) {
            @fclose($fp);
            if (is_file($cacheFile)) {
                @unlink($cacheFile);
            }
            return true;
        }

        @file_put_contents($cacheFile, json_encode(['offline_until' => time() + 5]), LOCK_EX);
        return false;
    }

    public static function resolveDbName(string $branch = 'nagarabhavi'): string
    {
        $env = EnvLoader::load();
        $b = BranchHelper::normalize($branch);
        if ($b === 'basaveshwaranagar') {
            return $env['DB_NAME_BASAVESHWARANAGAR'] ?: 'hmsc_basaveshwranagara';
        }
        return $env['DB_NAME_NAGARABHAVI'] ?: 'hmsci';
    }

    public static function getConnection(string $branch = 'nagarabhavi'): ?PDO
    {
        $dbName = self::resolveDbName($branch);

        if (isset(self::$connections[$dbName])) {
            return self::$connections[$dbName];
        }

        if (isset(self::$offlineDatabases[$dbName])) {
            return null;
        }

        $env = EnvLoader::load();
        $host = ($env['DB_HOST'] ?? '127.0.0.1') === 'localhost' ? '127.0.0.1' : ($env['DB_HOST'] ?? '127.0.0.1');
        $port = (int) ($env['DB_PORT'] ?? 3306) ?: 3306;
        $charset = $env['DB_CHARSET'] ?: 'utf8mb4';
        $user = $env['DB_USERNAME'] ?? 'root';
        $pass = $env['DB_PASSWORD'] ?? '';

        if (!self::isPortReachable($host, $port)) {
            self::$offlineDatabases[$dbName] = true;
            return null;
        }

        $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}";

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 1,
            ]);
            $pdo->exec("SET time_zone = '+05:30'");
            self::$connections[$dbName] = $pdo;
            return $pdo;
        } catch (Throwable) {
            self::$offlineDatabases[$dbName] = true;
            return null;
        }
    }

    public static function isDbLive(string $branch = 'nagarabhavi'): bool
    {
        $pdo = self::getConnection($branch);
        if ($pdo === null) {
            return false;
        }
        try {
            $pdo->query('SELECT 1');
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * @param array<int, mixed> $params
     * @return array<int, array<string, mixed>>|null
     */
    public static function fetchAll(string $sql, array $params = [], string $branch = 'nagarabhavi'): ?array
    {
        $pdo = self::getConnection($branch);
        if ($pdo === null) {
            return null;
        }
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll();
            return is_array($rows) ? $rows : [];
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param array<int, mixed> $params
     * @return array<string, mixed>|null
     */
    public static function fetchOne(string $sql, array $params = [], string $branch = 'nagarabhavi'): ?array
    {
        $rows = self::fetchAll($sql, $params, $branch);
        if (!is_array($rows) || $rows === []) {
            return null;
        }
        return $rows[0];
    }

    /**
     * @param array<int, mixed> $params
     * @return array{ok: bool, affectedRows?: int, insertId?: int, error?: string}
     */
    public static function execute(string $sql, array $params = [], string $branch = 'nagarabhavi'): array
    {
        $pdo = self::getConnection($branch);
        if ($pdo === null) {
            return ['ok' => false, 'error' => 'Database connection offline'];
        }
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return [
                'ok' => true,
                'affectedRows' => $stmt->rowCount(),
                'insertId' => (int) $pdo->lastInsertId(),
            ];
        } catch (Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public static function execRaw(string $sql, string $branch = 'nagarabhavi'): bool
    {
        $pdo = self::getConnection($branch);
        if ($pdo === null) {
            return false;
        }
        try {
            $pdo->exec($sql);
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    public static function tableExists(string $tableName, string $branch = 'nagarabhavi'): bool
    {
        $pdo = self::getConnection($branch);
        if ($pdo === null) {
            return false;
        }
        try {
            $stmt = $pdo->prepare('SHOW TABLES LIKE ?');
            $stmt->execute([$tableName]);
            $rows = $stmt->fetchAll();
            return is_array($rows) && count($rows) > 0;
        } catch (Throwable) {
            return false;
        }
    }
}
