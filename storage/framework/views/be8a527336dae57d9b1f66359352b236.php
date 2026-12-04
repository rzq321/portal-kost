<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="form-field">
        <label class="form-label">
            Nama Rumah Kost
            <span class="form-required">*</span>
        </label>
        <input type="text" name="name" value="<?php echo e(old('name', $kost->name ?? '')); ?>" required
               class="input-professional <?php echo e($errors->has('name') ? 'input-error' : ''); ?>">
        <?php $__errorArgs = ['name'];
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
                Tipe Kost
                <span class="form-required">*</span>
            </label>
            <select name="type" class="select-professional <?php echo e($errors->has('type') ? 'select-error' : ''); ?>">
                <?php $__currentLoopData = ['putra' => 'Kost Putra', 'putri' => 'Kost Putri', 'campur' => 'Kost Campur']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php if(old('type', $kost->type ?? 'campur') === $val): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['type'];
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
                Kota / Wilayah
                <span class="form-required">*</span>
            </label>
            <input type="text" name="city" value="<?php echo e(old('city', $kost->city ?? '')); ?>" placeholder="Contoh: Bandung" required
                   class="input-professional <?php echo e($errors->has('city') ? 'input-error' : ''); ?>">
            <?php $__errorArgs = ['city'];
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

<div class="form-field">
    <label class="form-label">
        Alamat Lengkap
        <span class="form-required">*</span>
    </label>
    <textarea name="address" rows="2" required class="textarea-professional <?php echo e($errors->has('address') ? 'textarea-error' : ''); ?>"><?php echo e(old('address', $kost->address ?? '')); ?></textarea>
    <?php $__errorArgs = ['address'];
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

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="form-field">
        <label class="form-label">
            Deskripsi Kost
            <span class="form-required">*</span>
        </label>
        <textarea name="description" rows="4" required class="textarea-professional <?php echo e($errors->has('description') ? 'textarea-error' : ''); ?>"><?php echo e(old('description', $kost->description ?? '')); ?></textarea>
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
            Peraturan Kost (Opsional)
        </label>
        <textarea name="rules" rows="4" class="textarea-professional <?php echo e($errors->has('rules') ? 'textarea-error' : ''); ?>"><?php echo e(old('rules', $kost->rules ?? '')); ?></textarea>
        <?php $__errorArgs = ['rules'];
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
        Fasilitas Umum
    </label>
    <div class="form-hint">Pilih semua fasilitas yang tersedia di kost ini.</div>
    <?php $selectedFacilities = old('facilities', $kost->facilities ?? []); ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <?php $__currentLoopData = $facilityOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="form-checkbox-label">
                <input type="checkbox" name="facilities[]" value="<?php echo e($facility); ?>" <?php if(in_array($facility, $selectedFacilities)): echo 'checked'; endif; ?> class="form-checkbox">
                <span><?php echo e($facility); ?></span>
            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <input type="text" name="bank_name" value="<?php echo e(old('bank_name', $kost->bank_name ?? 'BCA')); ?>" required
                       class="input-professional <?php echo e($errors->has('bank_name') ? 'input-error' : ''); ?>">
                <?php $__errorArgs = ['bank_name'];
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
                    Nomor Rekening
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="bank_account_number" value="<?php echo e(old('bank_account_number', $kost->bank_account_number ?? '')); ?>" required
                       class="input-professional <?php echo e($errors->has('bank_account_number') ? 'input-error' : ''); ?>">
                <?php $__errorArgs = ['bank_account_number'];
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
                    Atas Nama
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="bank_account_holder" value="<?php echo e(old('bank_account_holder', $kost->bank_account_holder ?? '')); ?>" required
                       class="input-professional <?php echo e($errors->has('bank_account_holder') ? 'input-error' : ''); ?>">
                <?php $__errorArgs = ['bank_account_holder'];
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
                    No. WhatsApp Admin
                </label>
                <input type="text" name="whatsapp_number" value="<?php echo e(old('whatsapp_number', $kost->whatsapp_number ?? '')); ?>" placeholder="0812xxxx"
                       class="input-professional <?php echo e($errors->has('whatsapp_number') ? 'input-error' : ''); ?>">
                <?php $__errorArgs = ['whatsapp_number'];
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
                   class="file-label <?php echo e($errors->has('cover_image') ? 'input-error' : ''); ?>">
            <div id="coverPreview" class="flex flex-wrap gap-2 mt-3"></div>
            <?php $__errorArgs = ['cover_image'];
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

        <div class="form-field mt-5">
            <label class="form-label">
                Galeri Foto Tambahan
            </label>
            <div class="form-hint">Bisa pilih banyak foto sekaligus.</div>
            <input type="file" name="gallery_images[]" multiple accept="image/jpeg,image/png,image/webp"
                   onchange="previewImages(this, 'galleryPreview')"
                   class="file-label <?php echo e($errors->has('gallery_images') ? 'input-error' : ''); ?>">
            <div id="galleryPreview" class="flex flex-wrap gap-2 mt-3"></div>
            <?php $__errorArgs = ['gallery_images'];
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

<div class="form-field mb-0">
    <label class="form-checkbox-label">
        <input type="checkbox" name="is_active" value="1" id="is_active" <?php if(old('is_active', $kost->is_active ?? true)): echo 'checked'; endif; ?> class="form-checkbox">
        <span>Tampilkan rumah kost ini di portal publik</span>
    </label>
</div><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\kosts\_form.blade.php ENDPATH**/ ?>