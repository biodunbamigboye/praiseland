<?php

namespace App\Models;

class VisitPlan extends BaseModel
{
    protected function casts(): array
    {
        return [
            'planned_date' => 'date',
            'bringing_children' => 'boolean',
            'guests_count' => 'integer',
        ];
    }
}
