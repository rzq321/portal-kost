<?php $__env->startSection('title', 'Kelola Pengguna - The Tjakra Mulawarman'); ?>
<?php $__env->startSection('content'); ?>
<div class="section-header">
    <div>
        <h1 class="section-title">Kelola Pengguna (Penyewa)</h1>
        <p class="section-subtitle">Kelola data penyewa, ubah peran, atau nonaktifkan akun.</p>
    </div>
</div>

<div class="card-professional overflow-hidden">
    <div class="table-mobile overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
                <tr>
                    <th class="px-4 py-4">Nama</th>
                    <th class="px-4 py-4">Email</th>
                    <th class="px-4 py-4">HP / WA</th>
                    <th class="px-4 py-4">Peran</th>
                    <th class="px-4 py-4">Total Booking</th>
                    <th class="px-4 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-200">
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-surface-50 transition-colors">
                        <td class="px-4 py-4 font-medium text-text-heading"><?php echo e($user->name); ?></td>
                        <td class="px-4 py-4 text-text-body"><?php echo e($user->email); ?></td>
                        <td class="px-4 py-4 text-text-body"><?php echo e($user->phone ?? '-'); ?></td>
                        <td class="px-4 py-4">
                            <span class="<?php echo e($user->isAdmin() ? 'badge-active' : 'badge-inactive'); ?> px-2.5 py-0.5">
                                <?php echo e($user->isAdmin() ? 'Admin' : 'Penyewa'); ?>

                            </span>
                        </td>
                        <td class="px-4 py-4 font-mono text-xs text-text-muted"><?php echo e($user->bookings_count); ?></td>
                        <td class="px-4 py-4 text-right space-x-2">
                            <a href="<?php echo e(route('admin.users.edit', $user)); ?>"
                               class="btn-brand text-xs sm:text-sm px-3 py-2 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487L19.5 7.125" />
                                </svg>
                                Edit
                            </a>
                            <?php if(!$user->isAdmin()): ?>
                                <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-icon text-xs btn-icon-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-text-muted">Belum ada pengguna penyewa terdaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex justify-center"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\users\index.blade.php ENDPATH**/ ?>