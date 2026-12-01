<?php

declare(strict_types=1);

namespace GM\Shared\Helpers;

/**
 * HTML escaping, base-path detection (supports both root "/" and XAMPP "/gm_website"),
 * and URL/asset generation helpers for server-rendered PHP views.
 */
final class ViewHelper
{
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function basePath(): string
    {
        $docRoot = (string) ($_SERVER['DOCUMENT_ROOT'] ?? '');
        if ($docRoot !== '') {
            $normDoc = rtrim(str_replace('\\', '/', (string) (realpath($docRoot) ?: $docRoot)), '/');
            $normGmw = rtrim(str_replace('\\', '/', (string) (realpath(GMW_ROOT) ?: GMW_ROOT)), '/');
            if ($normDoc !== '' && strcasecmp($normDoc, $normGmw) === 0) {
                return '';
            }
            if ($normDoc !== '' && stripos($normGmw, $normDoc . '/') === 0) {
                return '/' . trim(substr($normGmw, strlen($normDoc)), '/');
            }
        }

        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        foreach (['/api/index.php', '/hms-assets.php', '/index.php'] as $suffix) {
            if (str_ends_with($script, $suffix)) {
                $prefix = substr($script, 0, -strlen($suffix));
                return $prefix === '/' ? '' : rtrim($prefix, '/');
            }
        }

        return '';
    }

    public static function url(string $path = '/'): string
    {
        $base = self::basePath();
        $clean = '/' . ltrim($path, '/');
        if ($clean === '/') {
            return $base !== '' ? ($base . '/') : '/';
        }
        return $base . $clean;
    }

    public static function asset(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $base = self::basePath();
        $clean = '/' . ltrim($path, '/');
        return $base . $clean;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function jsonForScript(array $data): string
    {
        $json = json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        return $json !== false ? $json : '{}';
    }
}

