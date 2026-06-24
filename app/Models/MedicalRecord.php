<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\OrdersByPatientName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecord extends Model
{
    use OrdersByPatientName;

    protected $table = 'records';

    protected $fillable = [
        'patient_id',
        'clinical_record',
        'surgical_record',
        'allergic_record',
        'consult_reason',
        'current_disease',
        'presumptive_diagnosis',
        'treatment',
        'postops',
        'preops',
        'medication',
        'main_doctor',
        'inecod_admision_doctor',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
