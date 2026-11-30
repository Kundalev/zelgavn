<?php

namespace App\Support;

final class CookieConsent
{
    public const VERSION = '2026-11-24-v1';

    public static function allows(string $category, ?array $cookies = null): bool
    {
        $cookies ??= $_COOKIE;
        $value = $cookies['ZG_COOKIE_CONSENT'] ?? null;
        if (!is_string($value) || strlen($value) > 1024) {
            return false;
        }
        $choice = json_decode($value, true, 8);
        if (!is_array($choice) || ($choice['v'] ?? null) !== self::VERSION
            || !is_bool($choice['functional'] ?? null)
            || !is_bool($choice['analytics'] ?? null)) {
            return false;
        }

        return match ($category) {
            'functional' => $choice['functional'],
            'analytics' => $choice['analytics'],
            default => false,
        };
    }
}
