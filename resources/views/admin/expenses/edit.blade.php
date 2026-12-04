@extends('layouts.admin')
@section('title', 'Edit Pengeluaran - The Tjakra Mulawarman')
@section('content')
<div class="max-w-lg mx-auto px-4 sm:px-6 py-8 lg:py-12">
    <a href="{{ route('admin.expenses.index') }}" class="inline-flex items-center gap-2 text-xs text-brand-600 hover:text-brand-700 font-medium mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Pengeluaran
    </a>

    <div class="card-professional p-6 sm:p-8">
        <h1 class="text-xl font-bold text-text-heading mb-6">Edit Pengeluaran</h1>

        <form action="{{ route('admin.expenses.update', $expense) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label class="form-label">
                    Kategori
                    <span class="form-required">*</span>
                </label>
                <select name="category" class="select-professional {{ $errors->has('category') ? 'select-error' : '' }}" required>
                    <option value="Operasional" {{ old('category', $expense->category) === 'Operasional' ? 'selected' : '' }}>Operasional</option>
                    <option value="Perbaikan" {{ old('category', $expense->category) === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="Gaji" {{ old('category', $expense->category) === 'Gaji' ? 'selected' : '' }}>Gaji</option>
                    <option value="Listrik/Air" {{ old('category', $expense->category) === 'Listrik/Air' ? 'selected' : '' }}>Listrik/Air</option>
                    <option value="Lainnya" {{ old('category', $expense->category) === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('category')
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
                    Deskripsi
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="description" value="{{ old('description', $expense->description) }}" required
                       class="input-professional {{ $errors->has('description') ? 'input-error' : '' }}">
                @error('description')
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
                    Nominal
                    <span class="form-required">*</span>
                </label>
                <input type="number" step="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" required
                       class="input-professional {{ $errors->has('amount') ? 'input-error' : '' }}">
                @error('amount')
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
                    Tanggal
                    <span class="form-required">*</span>
                </label>
                <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date) }}" required
                       class="input-professional {{ $errors->has('expense_date') ? 'input-error' : '' }}">
                @error('expense_date')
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
</div>
@endsection
