<?php

namespace App\Support;

class MediaUrl
{
    private const IMAGE_EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];

    public static function isImage(?string $name): bool
    {
        if (! $name) {
            return false;
        }
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return in_array($ext, self::IMAGE_EXT, true);
    }

    public static function src(?string $name, string $subdir = ''): ?string
    {
        if (! $name) {
            return null;
        }

        $name = basename($name);
        if ($name === '') {
            return null;
        }

        $subdir = trim($subdir, '/');
        $path = $subdir !== '' ? $subdir . '/' . $name : $name;

        $base = (string) config('legacy_media.base_url', '');
        if ($base !== '') {
            $segments = array_map('rawurlencode', explode('/', $path));

            return rtrim($base, '/') . '/' . implode('/', $segments);
        }

        if (is_file(public_path('uploads/' . $path))) {
            return url('uploads/' . $path);
        }

        return null;
    }
}
