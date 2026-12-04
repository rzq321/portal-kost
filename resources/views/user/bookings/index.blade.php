@extends('layouts.app')

@section('title', 'Booking Saya - The Tjakra Mulawarman')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 lg:py-12">
        <div class="section-header">
            <div>
                <h1 class="section-title">Booking &amp; Sewa Saya</h1>
                <p class="section-subtitle">Pantau status verifikasi pembayaran dan jatuh tempo sewa kamar Anda.</p>
            </div>
            <a href="{{ route('portal.index') }}" class="btn-brand text-xs sm:text-sm px-4 py-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari Kost Lain
            </a>
        </div>

    @if($bookings->isEmpty())
        <div class="card-professional p-10 text-center fade-in-up">
            <div class="w-16 h-16 mx-auto rounded-full bg-surface-100 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.857-.364-1.678-1.003-2.258l-.303-.292a2.25 2.25 0 00-1.596-.66h-3.218a2.25 2.25 0 00-2.013 1.244l-.256.512a2.25 2.25 0 01-2.013 1.244H6.11a2.25 2.25 0 01-2.013-1.244l-.256-.512a2.25 2.25 0 00-2.013-1.244H3.75A2.25 2.25 0 001.5 15.75v4.162z" />
                </svg>
            </div>
            <h3 class="font-bold text-text-heading mb-2">Belum ada riwayat booking</h3>
            <p class="text-text-muted text-sm mb-6">Mulai cari kost yang sesuai dan ajukan booking kamar.</p>
            <a href="{{ route('portal.index') }}" class="btn-brand">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Jelajahi Rumah Kost
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($bookings as $booking)
                <div class="card-hover flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
                    <div class="flex items-start gap-4">
                        <img src="{{ $booking->room->primary_image_url }}" alt="Kamar"
                             class="w-24 h-20 object-cover rounded-xl border border-surface-200 flex-shrink-0 soft-shadow">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="text-[10px] font-mono text-text-muted">{{ $booking->booking_code }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </div>
                            <h2 class="font-bold text-text-heading">
                                {{ $booking->room->kost->name }} — Kamar {{ $booking->room->room_number }}
                            </h2>
                            <p class="text-xs text-text-muted mt-1">
                                Masuk: {{ $booking->check_in_date->format('d M Y') }} &bull;
                                Durasi: {{ $booking->duration_months }} bulan &bull;
                                Total: <span class="font-semibold text-text-heading">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </p>
                            @if($booking->status === 'active' && $booking->next_due_date)
                                <p class="text-xs text-emerald-700 font-medium mt-1 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Jatuh tempo berikutnya: {{ $booking->next_due_date->format('d M Y') }}
                                </p>
                            @endif
                            @if($booking->latestPayment && $booking->latestPayment->status === 'rejected')
                                <p class="text-xs text-rose-600 mt-1">
                                    Alasan penolakan: {{ $booking->latestPayment->rejection_reason }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                        <a href="{{ route('user.bookings.show', $booking) }}"
                           class="px-4 py-2.5 rounded-lg text-xs font-semibold flex items-center gap-2 {{ in_array($booking->status, ['pending_payment', 'rejected']) ? 'bg-brand-600 text-white hover:bg-brand-700' : 'bg-surface-100 text-text-body hover:bg-surface-200' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            @if(in_array($booking->status, ['pending_payment', 'rejected']))
                                Upload Bukti Bayar
                            @elseif($booking->status === 'active')
                                Detail / Bayar Bulanan
                            @else
                                Lihat Detail
                            @endif
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex justify-center">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
