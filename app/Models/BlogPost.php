<?php

namespace App\Models;

class BlogPost extends BaseModel
{
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }
}
