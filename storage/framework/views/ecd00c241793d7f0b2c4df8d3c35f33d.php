<?php $__env->startSection('title', 'Edit Rumah Kost - Admin The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <a href="<?php echo e(route('admin.kosts.index')); ?>" class="text-xs text-brand-600 hover:text-brand-700 font-medium flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Kost
            </a>
        </div>
        <a href="<?php echo e(route('portal.show', $kost)); ?>" target="_blank" class="text-xs text-text-muted hover:text-brand-600 font-medium flex items-center gap-1">
            Lihat di Portal
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
        </a>
        <a href="<?php echo e($kost->googleMapsUrl()); ?>" target="_blank" class="text-xs text-brand-600 hover:text-brand-700 font-medium flex items-center gap-1">
            Lihat di Google Maps
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </a>
    </div>

    <div class="card-professional p-6 sm:p-8 mb-8">
        <div class="section-header mb-6">
            <div>
                <h1 class="section-title">Edit Kost: <?php echo e($kost->name); ?></h1>
            </div>
        </div>

    <form action="<?php echo e(route('admin.kosts.update', $kost)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('admin.kosts._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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

<!-- Manajemen Foto Kost yang Sudah Terunggah -->
<div class="card-professional p-6 sm:p-8 mb-8">
    <h2 class="text-lg font-bold text-text-heading mb-4">Galeri Foto Tersimpan (<?php echo e($kost->images->count()); ?>)</h2>
    <?php if($kost->images->isEmpty()): ?>
        <div class="text-center py-8">
            <p class="text-text-muted text-sm">Belum ada foto terunggah untuk kost ini.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            <?php $__currentLoopData = $kost->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border border-surface-200 rounded-xl p-2.5 bg-surface-50 flex flex-col justify-between group hover:border-brand-300 transition-colors">
                    <img src="<?php echo e($image->url); ?>" alt="Foto Kost"
                         onclick="openLightbox('<?php echo e($image->url); ?>', '<?php echo e($kost->name); ?>')"
                         class="w-full h-32 object-cover rounded-lg cursor-pointer mb-2">
                    <div class="flex items-center justify-between gap-2 text-[10px]">
                        <?php if($image->is_cover): ?>
                            <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-700 font-semibold">Cover Utama</span>
                        <?php else: ?>
                            <form action="<?php echo e(route('admin.kosts.images.cover', [$kost, $image])); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-icon text-xs text-brand-600 hover:bg-brand-50 hover:text-brand-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </form>
                        <?php endif; ?>

                        <form action="<?php echo e(route('admin.kosts.images.destroy', [$kost, $image])); ?>" method="POST"
                              onsubmit="return confirm('Hapus foto ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-icon text-xs text-rose-600 hover:bg-rose-50 hover:text-rose-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>

<!-- Daftar Kamar di Kost Ini -->
<div class="card-professional p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-bold text-text-heading mb-4">Daftar Kamar (<?php echo e($kost->rooms->count()); ?>)</h2>
        <a href="<?php echo e(route('admin.rooms.create', ['kost_id' => $kost->id])); ?>"
           class="btn-brand text-xs sm:text-sm px-3 py-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kamar
        </a>
    </div>

    <?php if($kost->rooms->isEmpty()): ?>
        <div class="text-center py-8">
            <p class="text-text-muted text-sm">Belum ada kamar di kost ini.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $kost->rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border border-surface-200 rounded-xl p-3 flex items-center justify-between gap-3 group hover:border-brand-300 transition-colors">
                    <div class="flex items-center gap-3">
                        <img src="<?php echo e($room->primary_image_url); ?>" alt="Kamar" class="w-14 h-14 rounded-xl object-cover border border-surface-200 soft-shadow">
                        <div>
                            <p class="font-bold text-text-heading text-sm">Kamar <?php echo e($room->room_number); ?></p>
                            <p class="text-xs text-text-muted">Rp <?php echo e(number_format($room->price_per_month, 0, ',', '.')); ?></p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-semibold <?php echo e($room->statusBadgeClass()); ?>">
                                <?php echo e($room->statusLabel()); ?>

                            </span>
                        </div>
                    </div>
                    <a href="<?php echo e(route('admin.rooms.edit', $room)); ?>" class="btn-icon text-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487L19.5 7.125" />
                        </svg>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\kosts\edit.blade.php ENDPATH**/ ?>