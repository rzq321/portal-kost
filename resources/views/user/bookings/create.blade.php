@extends('layouts.app')

@section('title', 'Ajukan Booking Kamar - The Tjakra Mulawarman')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 lg:py-12">
    <a href="{{ route('portal.show', $room->kost) }}" class="inline-flex items-center gap-2 text-xs text-brand-600 hover:text-brand-700 font-medium mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke {{ $room->kost->name }}
    </a>

    <div class="card-professional p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-text-heading mb-2">Ajukan Booking Kamar</h1>
            <p class="text-text-muted text-sm">Lengkapi rencana tanggal masuk dan durasi sewa sebelum melakukan transfer.</p>
        </div>

        <div class="card-professional p-5 mb-6">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <img src="{{ $room->primary_image_url }}" alt="Kamar" class="w-24 h-20 rounded-xl object-cover soft-shadow">
                </div>
                <div>
                    <h2 class="font-bold text-text-heading">{{ $room->kost->name }} — Kamar {{ $room->room_number }}</h2>
                    <p class="text-[10px] text-text-muted">{{ $room->room_type }} {{ $room->size ? '(' . $room->size . ')' : '' }}</p>
                    <p class="text-sm font-bold text-brand-700 mt-1">Rp {{ number_format($room->price_per_month, 0, ',', '.') }} / bulan</p>
                </div>
            </div>
        </div>

        <form action="{{ route('user.bookings.store', $room) }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="form-field">
                    <label class="form-label">
                        Tanggal Rencana Masuk
                        <span class="form-required">*</span>
                    </label>
                    <input type="date" name="check_in_date" value="{{ old('check_in_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required
                           class="input-professional {{ $errors->has('check_in_date') ? 'input-error' : '' }}">
                    @error('check_in_date')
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
                        Durasi Sewa Awal
                        <span class="form-required">*</span>
                    </label>
                    <select name="duration_months" id="durationSelect"
                            class="select-professional {{ $errors->has('duration_months') ? 'select-error' : '' }}">
                        @foreach([1, 2, 3, 6, 12] as $months)
                            <option value="{{ $months }}" @selected((int) old('duration_months', 1) === $months)>
                                {{ $months }} Bulan
                            </option>
                        @endforeach
                    </select>
                    @error('duration_months')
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
                    Catatan Tambahan (Opsional)
                </label>
                <textarea name="notes" rows="3" placeholder="Misal: membawa motor, datang pukul 14.00 WIB..."
                          class="textarea-professional {{ $errors->has('notes') ? 'textarea-error' : '' }}">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="form-error">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="p-5 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-between">
                <span class="text-xs font-medium text-brand-800 uppercase tracking-wider">Estimasi Total Tagihan Awal</span>
                <span id="totalPreview" class="text-xl font-bold text-brand-700">
                    Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                </span>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-brand w-full py-3 form-actions-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    Lanjutkan ke Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const pricePerMonth = {{ (int) $room->price_per_month }};
    const durationSelect = document.getElementById('durationSelect');
    const totalPreview = document.getElementById('totalPreview');

    function updateTotal() {
        const total = pricePerMonth * parseInt(durationSelect.value || '1', 10);
        totalPreview.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    durationSelect.addEventListener('change', updateTotal);
    updateTotal();
</script>
@endpush