<?php $__env->startSection('title', 'Edit Kamar ' . $room->room_number . ' - Admin The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <a href="<?php echo e(route('admin.rooms.index')); ?>" class="text-xs text-brand-600 hover:text-brand-700 font-medium flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Kamar
            </a>
        </div>
        <a href="<?php echo e(route('admin.kosts.edit', $room->kost)); ?>" class="text-xs text-text-muted hover:text-brand-600 font-medium flex items-center gap-1">
            Kelola Kost: <?php echo e($room->kost->name); ?>

        </a>
    </div>

    <div class="card-professional p-6 sm:p-8 mb-8">
        <div class="section-header mb-6">
            <div>
                <h1 class="section-title">Edit Kamar <?php echo e($room->room_number); ?> (<?php echo e($room->kost->name); ?>)</h1>
            </div>
        </div>

        <form action="<?php echo e(route('admin.rooms.update', $room)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('admin.rooms._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="form-actions">
                <button type="submit" class="btn-brand w-full sm:w-auto form-actions-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

<div class="card-professional p-6 sm:p-8">
    <h2 class="text-lg font-bold text-text-heading mb-4">Foto Detail Kamar Tersimpan (<?php echo e($room->images->count()); ?>)</h2>
    <?php if($room->images->isEmpty()): ?>
        <p class="text-text-muted text-sm">Belum ada foto detail untuk kamar ini.</p>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            <?php $__currentLoopData = $room->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border border-surface-200 rounded-xl p-2.5 bg-surface-50 group hover:border-brand-300 transition-colors">
                    <img src="<?php echo e($image->url); ?>" alt="Foto Kamar"
                         onclick="openLightbox('<?php echo e($image->url); ?>', 'Kamar <?php echo e($room->room_number); ?>')"
                         class="w-full h-32 object-cover rounded-lg cursor-pointer mb-2">
                    <form action="<?php echo e(route('admin.rooms.images.destroy', [$room, $image])); ?>" method="POST"
                          onsubmit="return confirm('Hapus foto kamar ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="w-full text-xs text-center text-rose-600 hover:text-rose-700 font-medium flex items-center justify-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Hapus Foto
                                </button>
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\rooms\edit.blade.php ENDPATH**/ ?>