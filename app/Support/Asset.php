<?php

namespace App\Support;

/**
 * Helper pembentuk URL aset statis dengan cache-busting otomatis berbasis `filemtime`.
 */
final class Asset
{
    /**
     * Cache in-memory `filemtime` per path selama siklus request berjalan.
     *
     * @var array<string, int|false>
     */
    private static array $mtimeCache = [];

    public static function url(string $path): string
    {
        $cleanPath = ltrim($path, '/');
        if ($cleanPath === '') {
            return asset('');
        }

        if (! array_key_exists($cleanPath, self::$mtimeCache)) {
            $fullPath = public_path($cleanPath);
            self::$mtimeCache[$cleanPath] = is_file($fullPath) ? @filemtime($fullPath) : false;
        }

        $baseUrl = asset($cleanPath);
        $mtime = self::$mtimeCache[$cleanPath];

        return $mtime !== false ? ($baseUrl . '?v=' . $mtime) : $baseUrl;
    }
}
