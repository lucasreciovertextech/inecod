<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    protected $table = 'attachments';

    protected $fillable = [
        'data_file_name',
        'data_content_type',
        'data_file_size',
        'data_updated_at',
        'attachable_id',
        'attachable_type',
    ];

    protected function casts(): array
    {
        return [
            'data_updated_at' => 'datetime',
        ];
    }

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }
}
