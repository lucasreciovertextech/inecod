<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait OrdersByPatientName
{
    public function scopeOrderByPatientName(Builder $query): Builder
    {
        $table = $query->getModel()->getTable();

        return $query
            ->leftJoin('patients', "{$table}.patient_id", '=', 'patients.id')
            ->orderByRaw('LOWER(TRIM(patients.last_name))')
            ->orderByRaw('LOWER(TRIM(patients.first_name))')
            ->select("{$table}.*");
    }
}
