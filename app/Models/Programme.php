<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Programme extends BaseModel
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function occurrences(): HasMany
    {
        return $this->hasMany(ProgrammeOccurrence::class)->orderBy('occurrence_date');
    }
}
