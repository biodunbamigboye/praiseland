<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BaseModel extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (self::hasColumn('uuid') && ! $model->uuid) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public static function tableName(): string
    {
        return with(new static)->getTable();
    }

    public static function morphClass(): string
    {
        return with(new static)->getMorphClass();
    }

    public static function columns(): array
    {
        return Schema::getColumnListing(self::tableName());
    }

    public static function hasColumn(string|array ...$columns): bool
    {
        $allColumns = self::columns();

        return collect($columns)->flatten()->every(fn ($column) => in_array($column, $allColumns));
    }

    public static function visibleColumns(): array
    {
        return array_values(array_diff(self::columns(), with(new static)->hidden));
    }
}
