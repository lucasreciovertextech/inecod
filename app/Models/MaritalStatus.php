<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use App\Models\Concerns\OrdersByName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaritalStatus extends Model
{
    use HasActiveScope;
    use OrdersByName;

    protected $fillable = ['name'];

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }
}
