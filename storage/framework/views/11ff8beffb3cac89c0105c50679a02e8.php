<?php $__env->startSection('title', 'Edit Pengeluaran - The Tjakra Mulawarman'); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-lg mx-auto px-4 sm:px-6 py-8 lg:py-12">
    <a href="<?php echo e(route('admin.expenses.index')); ?>" class="inline-flex items-center gap-2 text-xs text-brand-600 hover:text-brand-700 font-medium mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Pengeluaran
    </a>

    <div class="card-professional p-6 sm:p-8">
        <h1 class="text-xl font-bold text-text-heading mb-6">Edit Pengeluaran</h1>

        <form action="<?php echo e(route('admin.expenses.update', $expense)); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-field">
                <label class="form-label">
                    Kategori
                    <span class="form-required">*</span>
                </label>
                <select name="category" class="select-professional <?php echo e($errors->has('category') ? 'select-error' : ''); ?>" required>
                    <option value="Operasional" <?php echo e(old('category', $expense->category) === 'Operasional' ? 'selected' : ''); ?>>Operasional</option>
                    <option value="Perbaikan" <?php echo e(old('category', $expense->category) === 'Perbaikan' ? 'selected' : ''); ?>>Perbaikan</option>
                    <option value="Gaji" <?php echo e(old('category', $expense->category) === 'Gaji' ? 'selected' : ''); ?>>Gaji</option>
                    <option value="Listrik/Air" <?php echo e(old('category', $expense->category) === 'Listrik/Air' ? 'selected' : ''); ?>>Listrik/Air</option>
                    <option value="Lainnya" <?php echo e(old('category', $expense->category) === 'Lainnya' ? 'selected' : ''); ?>>Lainnya</option>
                </select>
                <?php $__errorArgs = ['category'];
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
                    Deskripsi
                    <span class="form-required">*</span>
                </label>
                <input type="text" name="description" value="<?php echo e(old('description', $expense->description)); ?>" required
                       class="input-professional <?php echo e($errors->has('description') ? 'input-error' : ''); ?>">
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
                    Nominal
                    <span class="form-required">*</span>
                </label>
                <input type="number" step="0.01" name="amount" value="<?php echo e(old('amount', $expense->amount)); ?>" required
                       class="input-professional <?php echo e($errors->has('amount') ? 'input-error' : ''); ?>">
                <?php $__errorArgs = ['amount'];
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
                    Tanggal
                    <span class="form-required">*</span>
                </label>
                <input type="date" name="expense_date" value="<?php echo e(old('expense_date', $expense->expense_date)); ?>" required
                       class="input-professional <?php echo e($errors->has('expense_date') ? 'input-error' : ''); ?>">
                <?php $__errorArgs = ['expense_date'];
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\expenses\edit.blade.php ENDPATH**/ ?>