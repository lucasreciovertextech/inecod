<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use App\Models\Concerns\OrdersAlphabetically;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasActiveScope;
    use OrdersAlphabetically;

    protected $table = 'patients';

    protected $fillable = [
        'first_name',
        'last_name',
        'dni',
        'document_type_id',
        'phone',
        'cell_phone',
        'birth_date',
        'ocupation',
        'email',
        'sex',
        'marital_status_id',
        'medical_insurance_id',
        'medical_insurance_number',
        'address',
        'other',
        'reasons_coming',
        'referred_by',
        'referred_to',
        'treated_by',
        'active',
        'deactivated_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'active' => 'boolean',
            'deactivated_at' => 'datetime',
        ];
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function maritalStatus(): BelongsTo
    {
        return $this->belongsTo(MaritalStatus::class);
    }

    public function medicalInsurance(): BelongsTo
    {
        return $this->belongsTo(MedicalInsurance::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function studies(): HasMany
    {
        return $this->hasMany(Study::class);
    }

    public function surgeries(): HasMany
    {
        return $this->hasMany(Surgery::class);
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function listName(): string
    {
        $lastName = trim((string) $this->last_name);
        $firstName = trim((string) $this->first_name);

        if ($lastName !== '' && $firstName !== '') {
            return "{$lastName}, {$firstName}";
        }

        return $lastName !== '' ? $lastName : $firstName;
    }

    public function age(): ?int
    {
        return $this->birth_date?->age;
    }
}
