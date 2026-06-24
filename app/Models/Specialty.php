<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\OrdersByName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Specialty extends Model
{
    use OrdersByName;

    protected $fillable = ['name'];

    public function doctorData(): HasMany
    {
        return $this->hasMany(DoctorData::class);
    }

    public function activeDoctors()
    {
        return User::query()
            ->active()
            ->doctors()
            ->whereHas('doctorData', fn ($q) => $q->where('specialty_id', $this->id));
    }
}
