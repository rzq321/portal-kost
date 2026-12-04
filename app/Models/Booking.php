<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'room_id',
        'check_in_date',
        'duration_months',
        'total_price',
        'notes',
        'status',
        'next_due_date',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'next_due_date' => 'date',
            'duration_months' => 'integer',
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_payment' => 'Menunggu Pembayaran',
            'waiting_verification' => 'Menunggu Verifikasi',
            'active' => 'Aktif / Dikonfirmasi',
            'rejected' => 'Ditolak (Perlu Upload Ulang)',
            'completed' => 'Selesai (Check-out)',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending_payment' => 'bg-amber-100 text-amber-800',
            'waiting_verification' => 'bg-blue-100 text-blue-800',
            'active' => 'bg-emerald-100 text-emerald-800',
            'rejected' => 'bg-red-100 text-red-800',
            'completed' => 'bg-slate-200 text-slate-700',
            'cancelled' => 'bg-gray-100 text-gray-600',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Buat URL WhatsApp pengingat tagihan untuk penghuni.
     */
    public function whatsappReminderUrl(): ?string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $this->user?->phone);
        if (! $phone) {
            return null;
        }
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        if (! $this->user || ! $this->room || ! $this->room->kost) {
            return null;
        }

        $dueText = $this->next_due_date ? $this->next_due_date->format('d M Y') : '-';
        $message = sprintf(
            'Halo %s, pengingat sewa kamar %s (%s) untuk kode booking %s jatuh tempo pada %s. Silakan unggah bukti pembayaran di portal The Tjakra Mulawarman. Terima kasih.',
            $this->user->name,
            $this->room->room_number,
            $this->room->kost->name,
            $this->booking_code,
            $dueText
        );

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }
}
