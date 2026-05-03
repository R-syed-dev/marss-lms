<?php

namespace App\Support;

final class PublicDiskUrl
{
    /**
     * Root-relative URL for files on the public disk (avoids APP_URL / virtual host mismatches).
     */
    public static function make(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        return '/storage/'.str_replace('\\', '/', ltrim($path, '/'));
    }
}
