<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorData extends Model
{
    protected $table = 'doctor_data';

    protected $fillable = [
        'doctor_id',
        'first_name',
        'last_name',
        'phone',
        'cell_phone',
        'join_date',
        'category_id',
        'consult_price',
        'shift_time',
        'specialty_id',
    ];

    protected function casts(): array
    {
        return [
            'join_date' => 'date',
            'consult_price' => 'decimal:2',
            'shift_time' => 'integer',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
