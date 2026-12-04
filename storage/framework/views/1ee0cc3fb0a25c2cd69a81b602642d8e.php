<?php $__env->startSection('title', 'Tambah Pengeluaran - The Tjakra Mulawarman'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-professional p-6 sm:p-8 max-w-lg">
<h1 class="text-xl font-bold text-text-heading mb-6">Tambah Pengeluaran</h1>
<form action="<?php echo e(route('admin.expenses.store')); ?>" method="POST" class="space-y-5">
<?php echo csrf_field(); ?>

<div class="form-field">
    <label class="form-label">
        Kategori
        <span class="form-required">*</span>
    </label>
    <select name="category" class="select-professional <?php echo e($errors->has('category') ? 'select-error' : ''); ?>" required>
        <option value="Operasional">Operasional</option>
        <option value="Perbaikan">Perbaikan</option>
        <option value="Gaji">Gaji</option>
        <option value="Listrik/Air">Listrik/Air</option>
        <option value="Lainnya">Lainnya</option>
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
    <input type="text" name="description" class="input-professional <?php echo e($errors->has('description') ? 'input-error' : ''); ?>" required>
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
    <input type="number" step="0.01" name="amount" class="input-professional <?php echo e($errors->has('amount') ? 'input-error' : ''); ?>" required>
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
    <input type="date" name="expense_date" class="input-professional <?php echo e($errors->has('expense_date') ? 'input-error' : ''); ?>" required>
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
        Simpan
    </button>
</div>
</form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\expenses\create.blade.php ENDPATH**/ ?>