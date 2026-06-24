<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait OrdersAlphabetically
{
    public function scopeAlphabetical(Builder $query): Builder
    {
        $table = $query->getModel()->getTable();

        return $query
            ->orderByRaw("LOWER(TRIM({$table}.last_name))")
            ->orderByRaw("LOWER(TRIM({$table}.first_name))");
    }
}
