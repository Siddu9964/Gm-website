<?php

declare(strict_types=1);

namespace GM\Shared\Storage;

/**
 * File-locked persistent continuity storage used when local MySQL is paused/offline,
 * ensuring cross-request and cross-microservice consistency across appointments, patients, and inquiries.
 */
final class ContinuityStore
{
    private static function dirPath(): string
    {
        $dir = GMW_ROOT . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'continuity';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function readList(string $bucket): array
    {
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $bucket) ?: 'default';
        $file = self::dirPath() . DIRECTORY_SEPARATOR . $safe . '.json';
        if (!is_file($file)) {
            return [];
        }
        $fp = @fopen($file, 'rb');
        if ($fp === false) {
            return [];
        }
        try {
            @flock($fp, LOCK_SH);
            $raw = stream_get_contents($fp);
            $decoded = json_decode((string) $raw, true);
            return is_array($decoded) ? $decoded : [];
        } finally {
            @flock($fp, LOCK_UN);
            @fclose($fp);
        }
    }

    /**
     * Atomically mutate a JSON list bucket under exclusive file lock.
     *
     * @param callable(array<int, array<string, mixed>>): array{items: array<int, array<string, mixed>>, result: mixed} $mutator
     */
    public static function mutateList(string $bucket, callable $mutator): mixed
    {
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $bucket) ?: 'default';
        $file = self::dirPath() . DIRECTORY_SEPARATOR . $safe . '.json';
        $fp = @fopen($file, 'c+b');
        if ($fp === false) {
            $outcome = $mutator([]);
            return $outcome['result'] ?? null;
        }
        try {
            @flock($fp, LOCK_EX);
            $raw = stream_get_contents($fp);
            $current = json_decode((string) $raw, true);
            if (!is_array($current)) {
                $current = [];
            }

            $outcome = $mutator($current);
            $nextItems = $outcome['items'] ?? $current;

            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($nextItems, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
            fflush($fp);

            return $outcome['result'] ?? null;
        } finally {
            @flock($fp, LOCK_UN);
            @fclose($fp);
        }
    }
}

