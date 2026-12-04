<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="form-field">
        <label class="form-label">
            Pilih Rumah Kost
            <span class="form-required">*</span>
        </label>
        <select name="kost_id" required class="select-professional {{ $errors->has('kost_id') ? 'select-error' : '' }}">
            <option value="">-- Pilih Rumah Kost --</option>
            @foreach($kosts as $kost)
                <option value="{{ $kost->id }}"
                    @selected((int) old('kost_id', $room->kost_id ?? ($selectedKostId ?? 0)) === $kost->id)>
                    {{ $kost->name }}
                </option>
            @endforeach
        </select>
        @error('kost_id')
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
                Nomor / Nama Kamar
                <span class="form-required">*</span>
            </label>
            <input type="text" name="room_number" value="{{ old('room_number', $room->room_number ?? '') }}" placeholder="Contoh: A1 / 101" required
                   class="input-professional {{ $errors->has('room_number') ? 'input-error' : '' }}">
            @error('room_number')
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
                Tipe Kamar
                <span class="form-required">*</span>
            </label>
            <input type="text" name="room_type" value="{{ old('room_type', $room->room_type ?? 'Standard AC') }}" required
                   class="input-professional {{ $errors->has('room_type') ? 'input-error' : '' }}">
            @error('room_type')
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

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="form-field">
        <label class="form-label">
            Harga Sewa / Bulan (Rp)
            <span class="form-required">*</span>
        </label>
        <input type="number" name="price_per_month" value="{{ old('price_per_month', $room->price_per_month ?? 1500000) }}" min="100000" step="50000" required
               class="input-professional {{ $errors->has('price_per_month') ? 'input-error' : '' }}">
        @error('price_per_month')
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
            Ukuran Kamar (Opsional)
        </label>
        <input type="text" name="size" value="{{ old('size', $room->size ?? '') }}" placeholder="Contoh: 3x4 m"
               class="input-professional {{ $errors->has('size') ? 'input-error' : '' }}">
        @error('size')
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
            Status Kamar
            <span class="form-required">*</span>
        </label>
        <select name="status" class="select-professional {{ $errors->has('status') ? 'select-error' : '' }}">
            @foreach(['tersedia' => 'Tersedia', 'terisi' => 'Terisi', 'perbaikan' => 'Perbaikan'] as $val => $label)
                <option value="{{ $val }}" @selected(old('status', $room->status ?? 'tersedia') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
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
        Deskripsi Kamar (Opsional)
    </label>
    <textarea name="description" rows="3" class="textarea-professional {{ $errors->has('description') ? 'textarea-error' : '' }}">{{ old('description', $room->description ?? '') }}</textarea>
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
        Fasilitas Kamar
    </label>
    <div class="form-hint">Pilih semua fasilitas yang tersedia di kamar ini.</div>
    @php $selectedFacilities = old('facilities', $room->facilities ?? []); @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach($facilityOptions as $facility)
            <label class="form-checkbox-label">
                <input type="checkbox" name="facilities[]" value="{{ $facility }}" @checked(in_array($facility, $selectedFacilities)) class="form-checkbox">
                <span>{{ $facility }}</span>
            </label>
        @endforeach
    </div>
</div>

<div class="card-professional p-5">
    <div class="form-section">
        <div class="form-section-title">Foto Detail Kamar</div>
        <div class="form-section-description">Bisa pilih banyak foto sekaligus, maksimal 2 MB per foto.</div>

        <div class="form-field">
            <label class="form-label">
                Upload Foto Detail
            </label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                   onchange="previewImages(this, 'roomPhotosPreview')"
                   class="file-label {{ $errors->has('images') ? 'input-error' : '' }}">
            <div id="roomPhotosPreview" class="flex flex-wrap gap-2 mt-3"></div>
            @error('images')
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