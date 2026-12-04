<?php $__env->startSection('title', 'Ajukan Booking Kamar - The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 lg:py-12">
    <a href="<?php echo e(route('portal.show', $room->kost)); ?>" class="inline-flex items-center gap-2 text-xs text-brand-600 hover:text-brand-700 font-medium mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke <?php echo e($room->kost->name); ?>

    </a>

    <div class="card-professional p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-text-heading mb-2">Ajukan Booking Kamar</h1>
            <p class="text-text-muted text-sm">Lengkapi rencana tanggal masuk dan durasi sewa sebelum melakukan transfer.</p>
        </div>

        <div class="card-professional p-5 mb-6">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <img src="<?php echo e($room->primary_image_url); ?>" alt="Kamar" class="w-24 h-20 rounded-xl object-cover soft-shadow">
                </div>
                <div>
                    <h2 class="font-bold text-text-heading"><?php echo e($room->kost->name); ?> — Kamar <?php echo e($room->room_number); ?></h2>
                    <p class="text-[10px] text-text-muted"><?php echo e($room->room_type); ?> <?php echo e($room->size ? '(' . $room->size . ')' : ''); ?></p>
                    <p class="text-sm font-bold text-brand-700 mt-1">Rp <?php echo e(number_format($room->price_per_month, 0, ',', '.')); ?> / bulan</p>
                </div>
            </div>
        </div>

        <form action="<?php echo e(route('user.bookings.store', $room)); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="form-field">
                    <label class="form-label">
                        Tanggal Rencana Masuk
                        <span class="form-required">*</span>
                    </label>
                    <input type="date" name="check_in_date" value="<?php echo e(old('check_in_date', date('Y-m-d'))); ?>" min="<?php echo e(date('Y-m-d')); ?>" required
                           class="input-professional <?php echo e($errors->has('check_in_date') ? 'input-error' : ''); ?>">
                    <?php $__errorArgs = ['check_in_date'];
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
                        Durasi Sewa Awal
                        <span class="form-required">*</span>
                    </label>
                    <select name="duration_months" id="durationSelect"
                            class="select-professional <?php echo e($errors->has('duration_months') ? 'select-error' : ''); ?>">
                        <?php $__currentLoopData = [1, 2, 3, 6, 12]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $months): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($months); ?>" <?php if((int) old('duration_months', 1) === $months): echo 'selected'; endif; ?>>
                                <?php echo e($months); ?> Bulan
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['duration_months'];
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
                    Catatan Tambahan (Opsional)
                </label>
                <textarea name="notes" rows="3" placeholder="Misal: membawa motor, datang pukul 14.00 WIB..."
                          class="textarea-professional <?php echo e($errors->has('notes') ? 'textarea-error' : ''); ?>"><?php echo e(old('notes')); ?></textarea>
                <?php $__errorArgs = ['notes'];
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

            <div class="p-5 rounded-xl bg-brand-50 border border-brand-100 flex items-center justify-between">
                <span class="text-xs font-medium text-brand-800 uppercase tracking-wider">Estimasi Total Tagihan Awal</span>
                <span id="totalPreview" class="text-xl font-bold text-brand-700">
                    Rp <?php echo e(number_format($room->price_per_month, 0, ',', '.')); ?>

                </span>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-brand w-full py-3 form-actions-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    Lanjutkan ke Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    const pricePerMonth = <?php echo e((int) $room->price_per_month); ?>;
    const durationSelect = document.getElementById('durationSelect');
    const totalPreview = document.getElementById('totalPreview');

    function updateTotal() {
        const total = pricePerMonth * parseInt(durationSelect.value || '1', 10);
        totalPreview.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    durationSelect.addEventListener('change', updateTotal);
    updateTotal();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\user\bookings\create.blade.php ENDPATH**/ ?>