@extends('layouts.app')

@section('title', 'Verifikasi Email - The Tjakra Mulawarman')

@section('content')
<div class="min-h-screen flex flex-col">
    <header class="bg-white border-b border-surface-200 sticky top-0 z-20 soft-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('portal.index') }}" class="flex items-center gap-2 font-bold text-xl text-brand tracking-tight">
                <span class="text-brand">The Tjakra</span>
                <span class="text-text-muted">Mulawarman</span>
            </a>
            <a href="{{ route('portal.index') }}" class="text-sm font-medium text-text-muted hover:text-brand-600 transition-colors">
                ← Kembali ke Beranda
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center bg-surface-50 px-4 py-8">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-2xl border border-surface-200 soft-shadow p-8 sm:p-12">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 rounded-full bg-amber-50 flex items-center justify-center mx-auto mb-4">
                        <svg class="h-8 w-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-text-heading mb-2">Verifikasi Email</h1>
                    <p class="text-text-muted text-sm">Silakan verifikasi email Anda untuk melanjutkan.</p>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-100 text-amber-800 text-sm">
                        {{ session('warning') }}
                    </div>
                @endif

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 font-bold text-xs">1</span>
                        </div>
                        <div>
                            <p class="font-medium text-text-heading">Buka email Anda</p>
                            <p class="text-text-muted text-sm">Kami telah mengirimkan link verifikasi ke email yang didaftarkan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 font-bold text-xs">2</span>
                        </div>
                        <div>
                            <p class="font-medium text-text-heading">Klik link verifikasi</p>
                            <p class="text-text-muted text-sm">Klik tombol verifikasi dalam email untuk mengaktifkan akun Anda.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <span class="text-emerald-600 font-bold text-xs">3</span>
                        </div>
                        <div>
                            <p class="font-medium text-text-heading">Masuk ke sistem</p>
                            <p class="text-text-muted text-sm">Setelah terverifikasi, Anda dapat login dan mulai memesan kamar kost.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-surface-200">
                    <form method="POST" action="{{ route('verify.resend') }}" class="space-y-3">
                        @csrf
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda"
                               class="input-professional w-full">
                        @error('email')
                            <div class="form-error mt-1 text-xs">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn-brand w-full py-3">
                            Kirim Ulang Link Verifikasi
                        </button>
                    </form>
                    @error('email')
                        <div class="form-error mt-1 text-xs">{{ $message }}</div>
                    @enderror

                    <p class="text-center text-xs text-text-muted mt-4">
                        Sudah memiliki akun terverifikasi?
                        <a href="{{ route('login') }}" class="text-brand-600 font-medium hover:text-brand-700">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection