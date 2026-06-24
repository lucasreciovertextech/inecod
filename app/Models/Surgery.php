<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\OrdersByPatientName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surgery extends Model
{
    use OrdersByPatientName;

    protected $table = 'surgeries';

    protected $fillable = [
        'patient_id',
        'preop_diagnosis',
        'surgery_date',
        'protocol',
        'postop_complications',
        'complications',
        'evolution',
    ];

    protected function casts(): array
    {
        return [
            'surgery_date' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
