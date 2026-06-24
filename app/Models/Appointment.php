<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AppointmentKind;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $table = 'appointments';

    protected $fillable = [
        'is_legacy',
        'appointment_date',
        'doctor_id',
        'patient_id',
        'particular',
        'medical_insurance_id',
        'appointment_kind',
        'practice_id',
        'patient_dni',
        'patient_name',
        'patient_last_name',
        'patient_telephone',
        'appointment_start_time',
        'appointment_end_time',
        'done',
        'evolution',
        'without_time',
        'first_time',
        'comment',
        'over_appointment_date',
        'origin',
        'email_sent_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'is_legacy' => 'boolean',
            'appointment_date' => 'date',
            'particular' => 'boolean',
            'appointment_kind' => AppointmentKind::class,
            'done' => 'boolean',
            'without_time' => 'boolean',
            'first_time' => 'boolean',
            'email_sent_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medicalInsurance(): BelongsTo
    {
        return $this->belongsTo(MedicalInsurance::class);
    }

    public function practice(): BelongsTo
    {
        return $this->belongsTo(Practice::class);
    }

    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_legacy', false);
    }

    public function scopeNotCancelled(Builder $query): Builder
    {
        return $query->whereNull('cancelled_at');
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }

    public function statusLabel(): string
    {
        if ($this->isCancelled()) {
            return 'Cancelado';
        }

        if ($this->done) {
            return 'Completado';
        }

        return 'Pendiente';
    }

    public function scopeLegacy(Builder $query): Builder
    {
        return $query->where('is_legacy', true);
    }

    public function scopeBlocking(Builder $query): Builder
    {
        return $query->whereNull('cancelled_at')
            ->whereNull('over_appointment_date')
            ->whereNotNull('doctor_id')
            ->whereNotNull('appointment_date')
            ->whereNotNull('appointment_start_time')
            ->where(function (Builder $q): void {
                $q->where('is_legacy', false)
                    ->orWhere(function (Builder $legacy): void {
                        $legacy->where('is_legacy', true)
                            ->where('without_time', false)
                            ->whereNotNull('appointment_end_time');
                    });
            });
    }
}
