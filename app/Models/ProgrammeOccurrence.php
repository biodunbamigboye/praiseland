<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgrammeOccurrence extends BaseModel
{
    protected function casts(): array
    {
        return [
            'occurrence_date' => 'date',
            'is_override' => 'boolean',
        ];
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }
}
