<?php

declare(strict_types=1);

namespace GM\Shared\Helpers;

/**
 * Shared branch normalization, IST clock, time formatting, and specialty slug matching.
 */
final class BranchHelper
{
    public static function normalize(?string $branch): string
    {
        $norm = strtolower(trim((string) ($branch ?: 'nagarabhavi')));
        return str_contains($norm, 'basavesh') ? 'basaveshwaranagar' : 'nagarabhavi';
    }

    public static function alternate(string $branch): string
    {
        return self::normalize($branch) === 'nagarabhavi' ? 'basaveshwaranagar' : 'nagarabhavi';
    }

    public static function displayName(string $branch): string
    {
        return self::normalize($branch) === 'basaveshwaranagar'
            ? 'Basaveshwaranagar'
            : 'Nagarabhavi';
    }

    public static function todayIsoIst(): string
    {
        $tz = new \DateTimeZone('Asia/Kolkata');
        return (new \DateTimeImmutable('now', $tz))->format('Y-m-d');
    }

    public static function tomorrowIsoIst(): string
    {
        $tz = new \DateTimeZone('Asia/Kolkata');
        return (new \DateTimeImmutable('+1 day', $tz))->format('Y-m-d');
    }

    public static function compactDateIst(): string
    {
        return str_replace('-', '', self::todayIsoIst());
    }

    public static function nowIst(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
    }

    public static function formatTime12(?string $timeStr, string $fallback = '09:30 AM'): string
    {
        if ($timeStr === null || trim($timeStr) === '') {
            return $fallback;
        }
        $parts = explode(':', trim($timeStr));
        if (count($parts) < 2 || !is_numeric($parts[0])) {
            return $fallback;
        }
        $h = (int) $parts[0];
        $m = (int) ($parts[1] ?? 0);
        $ampm = $h >= 12 ? 'PM' : 'AM';
        $h12 = $h % 12;
        if ($h12 === 0) {
            $h12 = 12;
        }
        return sprintf('%02d:%02d %s', $h12, $m, $ampm);
    }

    public static function matchSpecialtySlug(?string $text): string
    {
        $norm = strtolower((string) ($text ?? ''));
        $map = [
            ['cardio', 'cardiology'],
            ['heart', 'cardiology'],
            ['ortho', 'orthopedics'],
            ['joint', 'orthopedics'],
            ['bone', 'orthopedics'],
            ['neuro', 'neurology-neurosurgery'],
            ['spine', 'neurology-neurosurgery'],
            ['uro', 'nephrology-urology'],
            ['nephro', 'nephrology-urology'],
            ['renal', 'nephrology-urology'],
            ['dialysis', 'nephrology-urology'],
            ['obg', 'obstetrics-gynecology'],
            ['gyn', 'obstetrics-gynecology'],
            ['obstet', 'obstetrics-gynecology'],
            ['matern', 'obstetrics-gynecology'],
            ['pediat', 'pediatrics-neonatology'],
            ['paediat', 'pediatrics-neonatology'],
            ['neonat', 'pediatrics-neonatology'],
            ['gastro', 'gastroenterology'],
            ['hepato', 'gastroenterology'],
            ['onco', 'oncology'],
            ['cancer', 'oncology'],
            ['plastic', 'plastic-cosmetic-surgery'],
            ['cosmetic', 'plastic-cosmetic-surgery'],
            ['laparo', 'general-laparoscopic-surgery'],
            ['general surg', 'general-laparoscopic-surgery'],
            ['surgery', 'general-laparoscopic-surgery'],
            ['pulmo', 'pulmonology-critical-care'],
            ['chest', 'pulmonology-critical-care'],
            ['icu', 'pulmonology-critical-care'],
            ['critical', 'pulmonology-critical-care'],
            ['ent', 'ent'],
            ['ear', 'ent'],
            ['derma', 'dermatology'],
            ['skin', 'dermatology'],
            ['dent', 'dentistry-maxillofacial'],
            ['maxillo', 'dentistry-maxillofacial'],
            ['oral', 'dentistry-maxillofacial'],
            ['physio', 'physiotherapy-rehabilitation'],
            ['rehab', 'physiotherapy-rehabilitation'],
            ['diet', 'physiotherapy-rehabilitation'],
            ['nutrit', 'physiotherapy-rehabilitation'],
            ['diabet', 'internal-medicine-diabetology'],
            ['medicine', 'internal-medicine-diabetology'],
            ['physician', 'internal-medicine-diabetology'],
        ];

        foreach ($map as [$needle, $slug]) {
            if (str_contains($norm, $needle)) {
                return $slug;
            }
        }

        return 'internal-medicine-diabetology';
    }
}

