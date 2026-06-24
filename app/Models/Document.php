<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasActiveScope;

    protected $fillable = ['name'];
}
