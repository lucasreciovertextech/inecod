<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait OrdersByName
{
    public function scopeAlphabetical(Builder $query): Builder
    {
        $table = $query->getModel()->getTable();

        return $query->orderByRaw("LOWER(TRIM({$table}.name))");
    }
}
