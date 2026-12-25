<?php

namespace App\Models;

class LivestreamSetting extends BaseModel
{
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'featured_at' => 'datetime',
        ];
    }

    public static function current(): self
    {
        return self::first() ?? self::create([
            'is_featured' => false,
            'title' => 'Sunday service',
            'video_url' => null,
            'facebook_page_url' => null,
        ]);
    }
}
