<?php

namespace App\Models;

use App\Helpers\ImageHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kost extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'city',
        'address',
        'description',
        'rules',
        'facilities',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'whatsapp_number',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function images(): HasMany
    {
        return $this->hasMany(KostImage::class)->orderByDesc('is_cover')->orderBy('id');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(KostImage::class)->where('is_cover', true)->latest('id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class)->orderBy('room_number');
    }

    public function availableRooms(): HasMany
    {
        return $this->hasMany(Room::class)->where('status', 'tersedia');
    }

    public function getCoverUrlAttribute(): string
    {
        $cover = $this->coverImage ?? $this->images->first();

        return ImageHelper::url($cover?->image_path, $this->name);
    }

    public function getMinPriceAttribute(): ?int
    {
        return $this->rooms->min('price_per_month');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'putra' => 'Kost Putra',
            'putri' => 'Kost Putri',
            default => 'Kost Campur',
        };
    }

    public function typeBadgeClass(): string
    {
        return match ($this->type) {
            'putra' => 'bg-blue-100 text-blue-800',
            'putri' => 'bg-pink-100 text-pink-800',
            default => 'bg-purple-100 text-purple-800',
        };
    }

    public function whatsappUrl(string $message = ''): ?string
    {
        if (blank($this->whatsapp_number)) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp_number);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        $url = 'https://wa.me/' . $phone;

        if ($message !== '') {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }

    public function googleMapsUrl(): string
    {
        $query = trim($this->name . ' ' . $this->address . ' ' . $this->city);

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($query);
    }
}
