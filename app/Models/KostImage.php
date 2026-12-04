<?php

namespace App\Models;

use App\Helpers\ImageHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KostImage extends Model
{
    protected $fillable = [
        'kost_id',
        'image_path',
        'caption',
        'is_cover',
    ];

    protected function casts(): array
    {
        return [
            'is_cover' => 'boolean',
        ];
    }

    public function kost(): BelongsTo
    {
        return $this->belongsTo(Kost::class);
    }

    public function getUrlAttribute(): string
    {
        return ImageHelper::url($this->image_path, $this->caption ?: 'Foto Kost');
    }
}
