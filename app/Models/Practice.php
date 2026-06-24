<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use App\Models\Concerns\OrdersByName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Practice extends Model
{
    use HasActiveScope;
    use OrdersByName;

    protected $fillable = ['name'];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function studies(): HasMany
    {
        return $this->hasMany(Study::class);
    }
}
