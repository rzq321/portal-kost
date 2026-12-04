<?php

namespace App\Models;

use App\Helpers\ImageHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Room extends Model
{
    protected $fillable = [
        'kost_id',
        'room_number',
        'room_type',
        'price_per_month',
        'size',
        'description',
        'facilities',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'price_per_month' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'room_number';
    }

    public function kost(): BelongsTo
    {
        return $this->belongsTo(Kost::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class)->orderBy('id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function activeBooking(): HasOne
    {
        return $this->hasOne(Booking::class)->where('status', 'active')->latest('id');
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $first = $this->images->first();

        return ImageHelper::url($first?->image_path, 'Kamar '.$this->room_number);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'tersedia';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'tersedia' => 'Tersedia',
            'terisi' => 'Terisi',
            'perbaikan' => 'Perbaikan',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'tersedia' => 'bg-emerald-100 text-emerald-800',
            'terisi' => 'bg-slate-200 text-slate-700',
            'perbaikan' => 'bg-amber-100 text-amber-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
