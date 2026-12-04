@extends('layouts.admin')
@section('title', 'Tambah Pengeluaran - The Tjakra Mulawarman')
@section('content')
<div class="card-professional p-6 sm:p-8 max-w-lg">
<h1 class="text-xl font-bold text-text-heading mb-6">Tambah Pengeluaran</h1>
<form action="{{ route('admin.expenses.store') }}" method="POST" class="space-y-5">
@csrf

<div class="form-field">
    <label class="form-label">
        Kategori
        <span class="form-required">*</span>
    </label>
    <select name="category" class="select-professional {{ $errors->has('category') ? 'select-error' : '' }}" required>
        <option value="Operasional">Operasional</option>
        <option value="Perbaikan">Perbaikan</option>
        <option value="Gaji">Gaji</option>
        <option value="Listrik/Air">Listrik/Air</option>
        <option value="Lainnya">Lainnya</option>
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
    <input type="text" name="description" class="input-professional {{ $errors->has('description') ? 'input-error' : '' }}" required>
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
    <input type="number" step="0.01" name="amount" class="input-professional {{ $errors->has('amount') ? 'input-error' : '' }}" required>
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
    <input type="date" name="expense_date" class="input-professional {{ $errors->has('expense_date') ? 'input-error' : '' }}" required>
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
        Simpan
    </button>
</div>
</form>
</div>
@endsection