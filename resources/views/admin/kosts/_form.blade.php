<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="form-field">
        <label class="form-label">
            Nama Rumah Kost
            <span class="form-required">*</span>
        </label>
        <input type="text" name="name" value="{{ old('name', $kost->name ?? '') }}" required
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

    <div class="grid grid-cols-2 gap-3">
        <div class="form-field">
            <label class="form-label">
                Tipe Kost
                <span class="form-required">*</span>
            </label>
            <select name="type" class="select-professional {{ $errors->has('type') ? 'select-error' : '' }}">
                @foreach(['putra' => 'Kost Putra', 'putri' => 'Kost Putri', 'campur' => 'Kost Campur'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('type', $kost->type ?? 'campur') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type')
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
                Kota / Wilayah
                <span class="form-required">*</span>
            </label>
            <input type="text" name="city" value="{{ old('city', $kost->city ?? '') }}" placeholder="Contoh: Bandung" required
                   class="input-professional {{ $errors->has('city') ? 'input-error' : '' }}">
            @error('city')
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
</div>

<div class="form-field">
    <label class="form-label">
        Alamat Lengkap
        <span class="form-required">*</span>
    </label>
    <textarea name="address" rows="2" required class="textarea-professional {{ $errors->has('address') ? 'textarea-error' : '' }}">{{ old('address', $kost->address ?? '') }}</textarea>
    @error('address')
        <div class="form-error">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            {{ $message }}
        </div>
    @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="form-field">
        <label class="form-label">
            Deskripsi Kost
            <span class="form-required">*</span>
        </label>
        <textarea name="description" rows="4" required class="textarea-professional {{ $errors->has('description') ? 'textarea-error' : '' }}">{{ old('description', $kost->description ?? '') }}</textarea>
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
            Peraturan Kost (Opsional)
        </label>
        <textarea name="rules" rows="4" class="textarea-professional {{ $errors->has('rules') ? 'textarea-error' : '' }}">{{ old('rules', $kost->rules ?? '') }}</textarea>
        @error('rules')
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
        Fasilitas Umum
    </label>
    <div class="form-hint">Pilih semua fasilitas yang tersedia di kost ini.</div>
    @php $selectedFacilities = old('facilities', $kost->facilities ?? []); @endphp
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach($facilityOptions as $facility)
            <label class="form-checkbox-label">
                <input type="checkbox" name="facilities[]" value="{{ $facility }}" @checked(in_array($facility, $selectedFacilities)) class="form-checkbox">
                <span>{{ $facility }}</span>
            </label>
        @endforeach
    </div>
</div>

<div class="card-professional p-5 mb-6">
    <div class="form-section">
        <div class="form-section-title">Informasi Rekening &amp; Kontak</div>
        <div class="form-section-description">Data rekening digunakan untuk verifikasi bukti pembayaran penyewa.</div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="form-field">
                <label class="form-label">
                    Nama Bank
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="bank_name" value="{{ old('bank_name', $kost->bank_name ?? 'BCA') }}" required
                       class="input-professional {{ $errors->has('bank_name') ? 'input-error' : '' }}">
                @error('bank_name')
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
                    Nomor Rekening
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $kost->bank_account_number ?? '') }}" required
                       class="input-professional {{ $errors->has('bank_account_number') ? 'input-error' : '' }}">
                @error('bank_account_number')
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
                    Atas Nama
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $kost->bank_account_holder ?? '') }}" required
                       class="input-professional {{ $errors->has('bank_account_holder') ? 'input-error' : '' }}">
                @error('bank_account_holder')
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
                    No. WhatsApp Admin
                </label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $kost->whatsapp_number ?? '') }}" placeholder="0812xxxx"
                       class="input-professional {{ $errors->has('whatsapp_number') ? 'input-error' : '' }}">
                @error('whatsapp_number')
                    <div class="form-error">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
    </div>
</div>

<div class="card-professional p-5">
    <div class="form-section">
        <div class="form-section-title">Foto Rumah Kost</div>
        <div class="form-section-description">Maksimal 2 MB per foto. Foto cover akan ditampilkan sebagai gambar utama.</div>

        <div class="form-field">
            <label class="form-label">
                Foto Utama / Cover (Tampak Depan)
            </label>
            <div class="form-hint">Pilih satu foto sebagai cover kost.</div>
            <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"
                   onchange="previewImages(this, 'coverPreview')"
                   class="file-label {{ $errors->has('cover_image') ? 'input-error' : '' }}">
            <div id="coverPreview" class="flex flex-wrap gap-2 mt-3"></div>
            @error('cover_image')
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-field mt-5">
            <label class="form-label">
                Galeri Foto Tambahan
            </label>
            <div class="form-hint">Bisa pilih banyak foto sekaligus.</div>
            <input type="file" name="gallery_images[]" multiple accept="image/jpeg,image/png,image/webp"
                   onchange="previewImages(this, 'galleryPreview')"
                   class="file-label {{ $errors->has('gallery_images') ? 'input-error' : '' }}">
            <div id="galleryPreview" class="flex flex-wrap gap-2 mt-3"></div>
            @error('gallery_images')
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
</div>

<div class="form-field mb-0">
    <label class="form-checkbox-label">
        <input type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $kost->is_active ?? true)) class="form-checkbox">
        <span>Tampilkan rumah kost ini di portal publik</span>
    </label>
</div>