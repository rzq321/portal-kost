<?php $__env->startSection('title', 'Tambah Kamar - Admin The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-center gap-2 mb-8">
        <a href="<?php echo e(route('admin.rooms.index')); ?>" class="text-xs text-brand-600 hover:text-brand-700 font-medium flex items-center gap-1">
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

        <form action="<?php echo e(route('admin.rooms.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('admin.rooms._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\rooms\create.blade.php ENDPATH**/ ?>