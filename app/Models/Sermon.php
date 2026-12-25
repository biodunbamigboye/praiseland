<?php

namespace App\Models;

class Sermon extends BaseModel
{
    protected function casts(): array
    {
        return [
            'preached_at' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function hasVideo(): bool
    {
        return filled($this->youtube_url);
    }

    public function hasAudio(): bool
    {
        return filled($this->audio_path) || filled($this->audio_filename);
    }

    public function formatLabel(): string
    {
        if ($this->hasVideo() && $this->hasAudio()) {
            return 'VIDEO + AUDIO';
        }
        if ($this->hasVideo()) {
            return 'VIDEO ONLY';
        }
        if ($this->hasAudio()) {
            return 'AUDIO ONLY';
        }

        return 'DRAFT';
    }
}
