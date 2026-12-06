<?php

declare(strict_types=1);

namespace App\Support;

final class PublicSlug
{
    public static function encode(string $slug): string
    {
        return rtrim(strtr(base64_encode($slug), '+/', '-_'), '=');
    }

    public static function resolve(string $publicSlug): ?string
    {
        $decoded = self::decode($publicSlug);

        if ($decoded !== null && self::isCanonical($decoded)) {
            return $decoded;
        }

        return self::isCanonical($publicSlug) ? $publicSlug : null;
    }

    private static function decode(string $publicSlug): ?string
    {
        $value = strtr($publicSlug, '-_', '+/');
        $remainder = strlen($value) % 4;

        if ($remainder !== 0) {
            $value .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode($value, true);

        return is_string($decoded) && $decoded !== '' ? $decoded : null;
    }

    private static function isCanonical(string $slug): bool
    {
        return preg_match('/^[0-9A-Za-z]{4,10}$/', $slug) === 1;
    }
}
