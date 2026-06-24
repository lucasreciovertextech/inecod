<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use App\Models\Concerns\OrdersByName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasActiveScope;
    use OrdersByName;

    protected $fillable = ['name'];

    public function doctorData(): HasMany
    {
        return $this->hasMany(DoctorData::class);
    }
}
