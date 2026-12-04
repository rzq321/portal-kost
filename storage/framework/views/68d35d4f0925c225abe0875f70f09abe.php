<?php $__env->startSection('title', 'Kelola Rumah Kost - Admin The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="section-header">
        <div>
            <h1 class="section-title">Kelola Rumah Kost</h1>
            <p class="section-subtitle">Tambah properti kost, kelola foto utama &amp; galeri, serta atur detail rekening pembayaran.</p>
        </div>
        <a href="<?php echo e(route('admin.kosts.create')); ?>" class="btn-brand text-xs sm:text-sm px-4 py-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Rumah Kost
        </a>
    </div>

<div class="card-professional overflow-hidden">
    <div class="table-mobile overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
                <tr>
                    <th class="px-4 py-4">Foto</th>
                    <th class="px-4 py-4">Nama & Kota</th>
                    <th class="px-4 py-4">Tipe</th>
                    <th class="px-4 py-4">Kamar</th>
                    <th class="px-4 py-4">Status</th>
                    <th class="px-4 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-200">
                <?php $__empty_1 = true; $__currentLoopData = $kosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-surface-50 transition-colors">
                        <td class="px-4 py-4">
                            <img src="<?php echo e($kost->cover_url); ?>" alt="<?php echo e($kost->name); ?>" class="w-16 h-12 rounded-xl object-cover border border-surface-200 soft-shadow">
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-bold text-text-heading"><?php echo e($kost->name); ?></p>
                            <p class="text-xs text-text-muted"><?php echo e($kost->city); ?> &bull; <?php echo e($kost->images->count()); ?> foto</p>
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($kost->typeBadgeClass()); ?>">
                                <?php echo e($kost->typeLabel()); ?>

                            </span>
                        </td>
                        <td class="px-4 py-4 text-xs">
                            <strong class="text-text-heading"><?php echo e($kost->available_rooms_count); ?></strong> tersedia dari <?php echo e($kost->rooms_count); ?> kamar
                        </td>
                        <td class="px-4 py-4 text-xs">
                            <span class="<?php echo e($kost->is_active ? 'badge-active' : 'badge-inactive'); ?> px-2.5 py-0.5">
                                <?php echo e($kost->is_active ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        </td>
                        <td class="px-4 py-4 text-right space-x-2">
                            <a href="<?php echo e(route('admin.rooms.create', ['kost_id' => $kost->id])); ?>"
                               class="btn-icon-brand text-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </a>
                            <a href="<?php echo e(route('admin.kosts.edit', $kost)); ?>"
                               class="btn-icon text-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487L19.5 7.125" />
                                </svg>
                            </a>
                            <form action="<?php echo e(route('admin.kosts.destroy', $kost)); ?>" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus kost ini beserta seluruh kamar dan fotonya?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-icon text-xs btn-icon-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-text-muted">Belum ada rumah kost terdaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex justify-center"><?php echo e($kosts->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\kosts\index.blade.php ENDPATH**/ ?>