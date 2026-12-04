@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->booking_code)

@section('content')
<div class="flex items-center gap-2 mb-8">
    <a href="{{ route('admin.bookings.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium flex items-center gap-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Booking
    </a>
</div>

<div class="card-professional p-6 sm:p-8 mb-8">
    <div class="section-header mb-6">
        <div>
            <p class="text-[10px] font-mono text-text-muted uppercase">{{ $booking->booking_code }}</p>
            <h1 class="section-title">{{ $booking->user->name }} — Kamar {{ $booking->room->room_number }}</h1>
            <p class="text-text-muted text-sm">{{ $booking->room->kost->name }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $booking->statusBadgeClass() }}">
                {{ $booking->statusLabel() }}
            </span>
            @if($booking->status === 'active')
                <form action="{{ route('admin.bookings.checkout', $booking) }}" method="POST"
                      onsubmit="return confirm('Proses check-out penghuni ini? Status kamar akan kembali menjadi Tersedia.')">
                    @csrf
                    <button type="submit" class="btn-ghost text-xs sm:text-sm px-3 py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Proses Check-out
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4">
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Email Penyewa:</span>
                <span class="text-text-body">{{ $booking->user->email }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">No. HP / WA:</span>
                <span class="text-text-body">{{ $booking->user->phone ?? '-' }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Catatan Penyewa:</span>
                <span class="text-text-body">{{ $booking->notes ?? '-' }}</span>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Tanggal Masuk:</span>
                <strong class="text-text-heading">{{ $booking->check_in_date->format('d M Y') }}</strong>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Durasi Awal:</span>
                <strong class="text-text-heading">{{ $booking->duration_months }} Bulan</strong>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Total Awal:</span>
                <strong class="text-brand-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
            </div>
            @if($booking->next_due_date)
                <div class="flex items-center gap-2">
                    <span class="text-text-muted">Jatuh Tempo Berikutnya:</span>
                    <strong class="text-emerald-700">{{ $booking->next_due_date->format('d M Y') }}</strong>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Daftar Bukti Pembayaran untuk Diverifikasi -->
<div class="card-professional p-6 mb-8">
    <div class="section-header mb-6">
        <div>
            <h2 class="section-title">Bukti Pembayaran ({{ $booking->payments->count() }})</h2>
        </div>
    </div>

    @if($booking->payments->isEmpty())
        <p class="text-sm text-slate-500">Penyewa belum mengunggah bukti pembayaran.</p>
    @else
        <div class="space-y-4">
            @foreach($booking->payments as $payment)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-col lg:flex-row gap-5 justify-between">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <img src="{{ $payment->proof_url }}" alt="Bukti Transfer"
                             onclick="openLightbox('{{ $payment->proof_url }}', 'Bukti Transfer {{ $booking->booking_code }}')"
                             class="w-40 h-40 object-cover rounded-xl border border-slate-300 bg-white cursor-pointer hover:opacity-85 flex-shrink-0">
                        <div class="space-y-1 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $payment->statusBadgeClass() }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600">Jenis: <strong>{{ $payment->payment_type === 'initial' ? 'Pembayaran Awal' : 'Perpanjangan Bulanan' }}</strong></p>
                            <p class="text-xs text-slate-600">Pengirim: {{ $payment->sender_name }} ({{ $payment->sender_bank }})</p>
                            <p class="text-xs text-slate-600">Tanggal Transfer: {{ $payment->transfer_date?->format('d M Y') ?? '-' }}</p>
                            <p class="text-xs text-indigo-600">*Klik gambar untuk memperbesar</p>
                            @if($payment->rejection_reason)
                                <p class="text-xs text-red-600 font-medium pt-1">Alasan Ditolak: {{ $payment->rejection_reason }}</p>
                            @endif
                            @if($payment->verifier)
                                <p class="text-xs text-slate-400">Diproses oleh {{ $payment->verifier->name }} ({{ $payment->verified_at?->format('d M Y H:i') }})</p>
                            @endif
                        </div>
                    </div>

                    @if($payment->status === 'pending')
                        <div class="flex flex-col gap-3 min-w-[260px]">
                            <form action="{{ route('admin.payments.approve', $payment) }}" method="POST"
                                  onsubmit="return confirm('Verifikasi pembayaran ini sebagai LUNAS?')">
                                @csrf
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Terima & Verifikasi Lunas
                                </button>
                            </form>

                            <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="space-y-2 p-3 rounded-xl bg-white border border-red-200">
                                @csrf
                                <input type="text" name="rejection_reason" placeholder="Alasan penolakan (wajib jika ditolak)..." required
                                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 flex items-center justify-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Tolak Bukti Pembayaran
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
