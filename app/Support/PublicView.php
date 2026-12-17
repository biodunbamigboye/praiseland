<?php

namespace App\Support;

final class PublicView
{
    public static function sections(): array
    {
        return require resource_path('data/public/sections.php');
    }

    public static function canonical(string $path = '/'): string
    {
        $origin = rtrim((string) config('app.url', 'http://localhost'), '/');
        $normalized = '/'.ltrim($path, '/');

        return $normalized === '/' ? $origin.'/' : $origin.$normalized;
    }
}
