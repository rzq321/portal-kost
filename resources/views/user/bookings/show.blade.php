@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking->booking_code)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 lg:py-12">
    <a href="{{ route('user.bookings.index') }}" class="inline-flex items-center gap-2 text-xs text-brand-600 hover:text-brand-700 font-medium mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Booking Saya
    </a>

    <div class="card-professional p-6 sm:p-8 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <p class="text-[10px] font-mono text-text-muted uppercase">Kode Booking: {{ $booking->booking_code }}</p>
                <h1 class="text-xl font-bold text-text-heading">
                    {{ $booking->room->kost->name }} — Kamar {{ $booking->room->room_number }}
                </h1>
            </div>
            <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $booking->statusBadgeClass() }}">
                {{ $booking->statusLabel() }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3 text-sm">
                <div class="flex items-center gap-2">
                    <span class="text-text-muted">Tanggal Masuk:</span>
                    <strong class="text-text-heading">{{ $booking->check_in_date->format('d M Y') }}</strong>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-text-muted">Durasi Awal:</span>
                    <strong class="text-text-heading">{{ $booking->duration_months }} Bulan</strong>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-text-muted">Total Tagihan Awal:</span>
                    <strong class="text-brand-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                </div>
                @if($booking->next_due_date)
                    <div class="flex items-center gap-2">
                        <span class="text-text-muted">Jatuh Tempo Berikutnya:</span>
                        <strong class="text-emerald-700">{{ $booking->next_due_date->format('d M Y') }}</strong>
                    </div>
                @endif
                @if($booking->notes)
                    <div class="flex items-center gap-2">
                        <span class="text-text-muted">Catatan:</span>
                        <span class="text-text-body">{{ $booking->notes }}</span>
                    </div>
                @endif
            </div>

            <div class="card-professional p-5">
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider mb-3">Instruksi Transfer Pembayaran</p>
                <div class="space-y-2">
                    <p class="text-text-body text-sm">Bank: <strong class="text-text-heading">{{ $booking->room->kost->bank_name }}</strong></p>
                    <p class="text-text-body text-sm">No. Rekening: <strong class="font-mono text-base text-text-heading">{{ $booking->room->kost->bank_account_number }}</strong></p>
                    <p class="text-text-body text-sm">Atas Nama: <strong class="text-text-heading">{{ $booking->room->kost->bank_account_holder }}</strong></p>
                </div>
                @if($booking->status === 'active')
                    <p class="mt-4 pt-3 border-t border-surface-200 text-xs text-brand-600 font-medium">
                        Tagihan perpanjangan bulanan: <strong>Rp {{ number_format($booking->room->price_per_month, 0, ',', '.') }}</strong> / bulan.
                    </p>
                @endif
            </div>
        </div>

        @if(in_array($booking->status, ['pending_payment', 'rejected']))
            <form action="{{ route('user.bookings.cancel', $booking) }}" method="POST" class="mt-6 pt-4 border-t border-surface-200"
                  onsubmit="return confirm('Yakin ingin membatalkan pengajuan booking ini?')">
                @csrf
                <button type="submit" class="btn-ghost text-xs sm:text-sm px-3 py-2 text-rose-600 hover:bg-rose-50 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Batalkan Pengajuan
                </button>
            </form>
        @endif
    </div>

    <!-- Form Upload Bukti Pembayaran -->
    @if(in_array($booking->status, ['pending_payment', 'rejected', 'active']))
        <div class="card-professional p-6 sm:p-8 mb-8">
            <h2 class="text-lg font-bold text-text-heading mb-3">
                {{ $booking->status === 'active' ? 'Unggah Bukti Pembayaran Sewa Bulanan' : 'Unggah Bukti Pembayaran' }}
            </h2>
            <p class="text-[10px] text-text-muted mb-6">
                Unggah foto struk transfer / screenshot mobile banking (JPG, PNG, atau WEBP maksimal 2 MB).
            </p>

<form action="{{ route('user.bookings.upload-payment', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="form-field">
            <label class="form-label">
                Nama Pengirim Rekening
                <span class="form-required">*</span>
            </label>
            <input type="text" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" required
                   class="input-professional {{ $errors->has('sender_name') ? 'input-error' : '' }}">
            @error('sender_name')
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-field">
            <label class="form-label">
                Bank / E-Wallet Asal
                <span class="form-required">*</span>
            </label>
            <input type="text" name="sender_bank" value="{{ old('sender_bank') }}" placeholder="Contoh: BCA / Mandiri / GoPay" required
                   class="input-professional {{ $errors->has('sender_bank') ? 'input-error' : '' }}">
            @error('sender_bank')
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-field">
            <label class="form-label">
                Tanggal Transfer
                <span class="form-required">*</span>
            </label>
            <input type="date" name="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required
                   class="input-professional {{ $errors->has('transfer_date') ? 'input-error' : '' }}">
            @error('transfer_date')
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="form-field">
        <label class="form-label">
            Foto Bukti Transfer
            <span class="form-required">*</span>
        </label>
        <div class="form-hint">Unggah foto struk transfer / screenshot mobile banking (JPG, PNG, atau WEBP maksimal 2 MB).</div>
        <input type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" required
               onchange="previewImages(this, 'proofPreview')"
               class="file-label {{ $errors->has('proof_image') ? 'input-error' : '' }}">
        <div id="proofPreview" class="flex flex-wrap gap-3 mt-3"></div>
        @error('proof_image')
            <div class="form-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-brand w-full py-3 form-actions-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Kirim Bukti Pembayaran
        </button>
    </div>
</form>
        </div>
    @endif

    <!-- Riwayat Pembayaran -->
    <div class="card-professional p-6 sm:p-8">
        <h2 class="text-lg font-bold text-text-heading mb-6">Riwayat Bukti Pembayaran</h2>

        @if($booking->payments->isEmpty())
            <div class="text-center py-8">
                <p class="text-text-muted text-sm">Belum ada bukti pembayaran yang diunggah.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($booking->payments as $payment)
                    <div class="card-professional p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <img src="{{ $payment->proof_url }}" alt="Bukti Bayar"
                                 onclick="openLightbox('{{ $payment->proof_url }}', 'Bukti Pembayaran {{ $booking->booking_code }}')"
                                 class="w-16 h-16 object-cover rounded-lg border border-surface-200 cursor-pointer hover:opacity-80">
                            <div class="text-sm">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-text-heading">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $payment->statusBadgeClass() }}">
                                        {{ $payment->statusLabel() }}
                                    </span>
                                </div>
                                <p class="text-xs text-text-muted">
                                    Tipe: {{ $payment->payment_type === 'initial' ? 'Pembayaran Awal' : 'Sewa Bulanan' }} &bull;
                                    Pengirim: {{ $payment->sender_name }} ({{ $payment->sender_bank }})
                                </p>
                                <p class="text-[10px] text-text-muted">
                                    Diunggah: {{ $payment->created_at->format('d M Y H:i') }}
                                </p>
                                @if($payment->rejection_reason)
                                    <p class="text-xs text-rose-600 mt-1">Alasan ditolak: {{ $payment->rejection_reason }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
