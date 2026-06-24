<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\OrdersAlphabetically;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use OrdersAlphabetically;

    public const TYPE_DOCTOR = 'Doctor';

    protected $table = 'users';

    protected $fillable = [
        'email',
        'first_name',
        'last_name',
        'active',
        'role',
        'type',
        'deactivated_at',
        'crypted_password',
        'password_salt',
        'persistence_token',
        'single_access_token',
        'perishable_token',
    ];

    protected $hidden = [
        'crypted_password',
        'password_salt',
        'persistence_token',
        'single_access_token',
        'perishable_token',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'role' => UserRole::class,
            'last_request_at' => 'datetime',
            'current_login_at' => 'datetime',
            'last_login_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return (string) $this->crypted_password;
    }

    public function getAuthPasswordSalt(): string
    {
        return (string) $this->password_salt;
    }

    public function doctorData(): HasOne
    {
        return $this->hasOne(DoctorData::class, 'doctor_id');
    }

    public function workingDays(): HasMany
    {
        return $this->hasMany(WorkingDay::class, 'doctor_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function isDoctor(): bool
    {
        return $this->type === self::TYPE_DOCTOR;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSecretary(): bool
    {
        return $this->role === UserRole::Secretary;
    }

    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isSecretary() || $this->isDoctor();
    }

    public function fullName(): string
    {
        if ($this->isDoctor() && $this->doctorData) {
            return trim($this->doctorData->first_name.' '.$this->doctorData->last_name);
        }

        return trim(($this->first_name ?? '').' '.($this->last_name ?? ''));
    }

    public function listName(): string
    {
        if ($this->isDoctor() && $this->doctorData) {
            $lastName = trim((string) $this->doctorData->last_name);
            $firstName = trim((string) $this->doctorData->first_name);
        } else {
            $lastName = trim((string) ($this->last_name ?? ''));
            $firstName = trim((string) ($this->first_name ?? ''));
        }

        if ($lastName !== '' && $firstName !== '') {
            return "{$lastName}, {$firstName}";
        }

        return $lastName !== '' ? $lastName : $firstName;
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->whereNull('deactivated_at');
    }

    public function scopeDoctors($query)
    {
        return $query->where('type', self::TYPE_DOCTOR);
    }

    public function scopeDoctorsAlphabetical(Builder $query): Builder
    {
        return $query
            ->join('doctor_data', 'users.id', '=', 'doctor_data.doctor_id')
            ->orderByRaw('LOWER(TRIM(doctor_data.last_name))')
            ->orderByRaw('LOWER(TRIM(doctor_data.first_name))')
            ->select('users.*');
    }
}
