<?php $__env->startSection('title', 'Kelola Kamar - Admin The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-text-heading">Kelola Kamar & Foto Detail</h1>
        <p class="text-text-muted text-sm">Atur unit kamar, harga sewa, status ketersediaan, serta foto detail interior kamar.</p>
    </div>
    <a href="<?php echo e(route('admin.rooms.create')); ?>" class="btn-brand text-xs sm:text-sm px-4 py-2">+ Tambah Kamar</a>
</div>

<form action="<?php echo e(route('admin.rooms.index')); ?>" method="GET" class="card-professional p-5 mb-8 flex flex-wrap gap-3">
    <select name="kost_id" class="select-professional">
        <option value="">Semua Rumah Kost</option>
        <?php $__currentLoopData = $kosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($kost->id); ?>" <?php if(request()->integer('kost_id') === $kost->id): echo 'selected'; endif; ?>><?php echo e($kost->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <select name="status" class="select-professional">
        <option value="">Semua Status</option>
        <option value="tersedia" <?php if(request('status') === 'tersedia'): echo 'selected'; endif; ?>>Tersedia</option>
        <option value="terisi" <?php if(request('status') === 'terisi'): echo 'selected'; endif; ?>>Terisi</option>
        <option value="perbaikan" <?php if(request('status') === 'perbaikan'): echo 'selected'; endif; ?>>Perbaikan</option>
    </select>

    <button type="submit" class="btn-brand text-xs sm:text-sm px-4 py-2">Filter</button>
</form>

<div class="card-professional overflow-hidden">
    <div class="table-mobile overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
                <tr>
                    <th class="px-4 py-4">Foto</th>
                    <th class="px-4 py-4">Kamar</th>
                    <th class="px-4 py-4">Rumah Kost</th>
                    <th class="px-4 py-4">Harga / Bulan</th>
                    <th class="px-4 py-4">Status</th>
                    <th class="px-4 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-200">
                <?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-surface-50 transition-colors">
                        <td class="px-4 py-4">
                            <img src="<?php echo e($room->primary_image_url); ?>" alt="Kamar" class="w-16 h-12 rounded-xl object-cover border border-surface-200 soft-shadow">
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-bold text-text-heading">Kamar <?php echo e($room->room_number); ?></p>
                            <p class="text-xs text-text-muted"><?php echo e($room->room_type); ?> &bull; <?php echo e($room->images->count()); ?> foto</p>
                        </td>
                        <td class="px-4 py-4 text-text-body"><?php echo e($room->kost->name); ?></td>
                        <td class="px-4 py-4 font-semibold text-brand-700">Rp <?php echo e(number_format($room->price_per_month, 0, ',', '.')); ?></td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($room->statusBadgeClass()); ?>">
                                <?php echo e($room->statusLabel()); ?>

                            </span>
                        </td>
                        <td class="px-4 py-4 text-right space-x-2">
                            <a href="<?php echo e(route('admin.rooms.edit', $room)); ?>"
                               class="btn-brand text-xs sm:text-sm px-3 py-2 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487L19.5 7.125" />
                                </svg>
                                Edit & Foto
                            </a>
                            <form action="<?php echo e(route('admin.rooms.destroy', $room)); ?>" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus kamar ini beserta seluruh fotonya?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-icon text-xs btn-icon-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-text-muted">Belum ada data kamar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex justify-center"><?php echo e($rooms->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\rooms\index.blade.php ENDPATH**/ ?>