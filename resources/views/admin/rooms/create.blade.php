@extends('layouts.admin')

@section('title', 'Tambah Kamar - Admin The Tjakra Mulawarman')

@section('content')
    <div class="flex items-center gap-2 mb-8">
        <a href="{{ route('admin.rooms.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Kamar
        </a>
    </div>

    <div class="card-professional p-6 sm:p-8">
        <div class="section-header mb-6">
            <div>
                <h1 class="section-title">Tambah Unit Kamar Baru</h1>
            </div>
        </div>

        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.rooms._form')

            <div class="form-actions">
                <button type="submit" class="btn-brand w-full sm:w-auto form-actions-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Kamar
                </button>
            </div>
        </form>
    </div>
@endsection
