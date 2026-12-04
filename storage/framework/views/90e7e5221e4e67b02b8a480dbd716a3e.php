<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="form-field">
        <label class="form-label">
            Pilih Rumah Kost
            <span class="form-required">*</span>
        </label>
        <select name="kost_id" required class="select-professional <?php echo e($errors->has('kost_id') ? 'select-error' : ''); ?>">
            <option value="">-- Pilih Rumah Kost --</option>
            <?php $__currentLoopData = $kosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($kost->id); ?>"
                    <?php if((int) old('kost_id', $room->kost_id ?? ($selectedKostId ?? 0)) === $kost->id): echo 'selected'; endif; ?>>
                    <?php echo e($kost->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['kost_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="form-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div class="form-field">
            <label class="form-label">
                Nomor / Nama Kamar
                <span class="form-required">*</span>
            </label>
            <input type="text" name="room_number" value="<?php echo e(old('room_number', $room->room_number ?? '')); ?>" placeholder="Contoh: A1 / 101" required
                   class="input-professional <?php echo e($errors->has('room_number') ? 'input-error' : ''); ?>">
            <?php $__errorArgs = ['room_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <?php echo e($message); ?>

                </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-field">
            <label class="form-label">
                Tipe Kamar
                <span class="form-required">*</span>
            </label>
            <input type="text" name="room_type" value="<?php echo e(old('room_type', $room->room_type ?? 'Standard AC')); ?>" required
                   class="input-professional <?php echo e($errors->has('room_type') ? 'input-error' : ''); ?>">
            <?php $__errorArgs = ['room_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <?php echo e($message); ?>

                </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="form-field">
        <label class="form-label">
            Harga Sewa / Bulan (Rp)
            <span class="form-required">*</span>
        </label>
        <input type="number" name="price_per_month" value="<?php echo e(old('price_per_month', $room->price_per_month ?? 1500000)); ?>" min="100000" step="50000" required
               class="input-professional <?php echo e($errors->has('price_per_month') ? 'input-error' : ''); ?>">
        <?php $__errorArgs = ['price_per_month'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="form-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="form-field">
        <label class="form-label">
            Ukuran Kamar (Opsional)
        </label>
        <input type="text" name="size" value="<?php echo e(old('size', $room->size ?? '')); ?>" placeholder="Contoh: 3x4 m"
               class="input-professional <?php echo e($errors->has('size') ? 'input-error' : ''); ?>">
        <?php $__errorArgs = ['size'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="form-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="form-field">
        <label class="form-label">
            Status Kamar
            <span class="form-required">*</span>
        </label>
        <select name="status" class="select-professional <?php echo e($errors->has('status') ? 'select-error' : ''); ?>">
            <?php $__currentLoopData = ['tersedia' => 'Tersedia', 'terisi' => 'Terisi', 'perbaikan' => 'Perbaikan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>" <?php if(old('status', $room->status ?? 'tersedia') === $val): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="form-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div class="form-field">
    <label class="form-label">
        Deskripsi Kamar (Opsional)
    </label>
    <textarea name="description" rows="3" class="textarea-professional <?php echo e($errors->has('description') ? 'textarea-error' : ''); ?>"><?php echo e(old('description', $room->description ?? '')); ?></textarea>
    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="form-error">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <?php echo e($message); ?>

        </div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="form-field">
    <label class="form-label">
        Fasilitas Kamar
    </label>
    <div class="form-hint">Pilih semua fasilitas yang tersedia di kamar ini.</div>
    <?php $selectedFacilities = old('facilities', $room->facilities ?? []); ?>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <?php $__currentLoopData = $facilityOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="form-checkbox-label">
                <input type="checkbox" name="facilities[]" value="<?php echo e($facility); ?>" <?php if(in_array($facility, $selectedFacilities)): echo 'checked'; endif; ?> class="form-checkbox">
                <span><?php echo e($facility); ?></span>
            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                   class="file-label <?php echo e($errors->has('images') ? 'input-error' : ''); ?>">
            <div id="roomPhotosPreview" class="flex flex-wrap gap-2 mt-3"></div>
            <?php $__errorArgs = ['images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="form-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <?php echo e($message); ?>

                </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>
</div><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\rooms\_form.blade.php ENDPATH**/ ?>