@extends('layouts.admin')
@section('title', 'Edit Pengguna - The Tjakra Mulawarman')
@section('content')
<div class="max-w-lg mx-auto px-4 sm:px-6 py-8 lg:py-12">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-xs text-brand-600 hover:text-brand-700 font-medium mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Pengguna
    </a>

    <div class="card-professional p-6 sm:p-8">
        <h1 class="text-xl font-bold text-text-heading mb-6">Edit Pengguna: {{ $user->name }}</h1>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label class="form-label">
                    Nama Lengkap
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="input-professional {{ $errors->has('name') ? 'input-error' : '' }}">
                @error('name')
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
                    Email
                    <span class="form-required">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="input-professional {{ $errors->has('email') ? 'input-error' : '' }}">
                @error('email')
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
                    Nomor WhatsApp / HP
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0812xxxxxxxx" required
                       class="input-professional {{ $errors->has('phone') ? 'input-error' : '' }}">
                @error('phone')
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
                    Peran Pengguna
                    <span class="form-required">*</span>
                </label>
                <select name="role" class="select-professional {{ $errors->has('role') ? 'select-error' : '' }}" required>
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>Penyewa</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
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
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    @if($user->bookings->count() > 0)
        <div class="card-professional p-6 sm:p-8 mt-8">
            <h2 class="text-lg font-bold text-text-heading mb-4">Riwayat Booking ({{ $user->bookings->count() }})</h2>
            <div class="table-mobile overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
                        <tr>
                            <th class="px-4 py-4">Kode Booking</th>
                            <th class="px-4 py-4">Kost & Kamar</th>
                            <th class="px-4 py-4">Status</th>
                            <th class="px-4 py-4">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-200">
                        @foreach($user->bookings as $booking)
                            <tr class="group hover:bg-surface-50 transition-colors">
                                <td class="px-4 py-4 font-mono text-xs text-text-muted">{{ $booking->booking_code }}</td>
                                <td class="px-4 py-4 text-text-body">
                                    {{ $booking->room->kost->name }} — Kamar {{ $booking->room->room_number }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $booking->statusBadgeClass() }}">
                                        {{ $booking->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 font-semibold text-text-heading">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
