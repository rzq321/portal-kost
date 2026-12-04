<?php $__env->startSection('title', 'Pengeluaran - The Tjakra Mulawarman'); ?>
<?php $__env->startSection('content'); ?>
    <div class="section-header">
        <div>
            <h1 class="section-title">Pengeluaran Bisnis</h1>
            <p class="section-subtitle">Kelola catatan pengeluaran operasional kost.</p>
        </div>
        <a href="<?php echo e(route('admin.expenses.create')); ?>" class="btn-brand text-xs sm:text-sm px-4 py-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Pengeluaran
        </a>
    </div>
<div class="card-professional overflow-x-auto table-mobile">
<table class="w-full text-sm text-left">
<thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
<tr><th class="px-4 py-4">Tanggal</th><th class="px-4 py-4">Deskripsi</th><th class="px-4 py-4">Kategori</th><th class="px-4 py-4">Nominal</th><th class="px-4 py-4 text-right">Aksi</th></tr>
</thead>
<tbody class="divide-y divide-surface-200">
<?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr class="hover:bg-surface-50 transition-colors">
<td class="px-4 py-4 text-text-body"><?php echo e($e->expense_date); ?></td>
<td class="px-4 py-4 text-text-body"><?php echo e($e->description); ?></td>
<td class="px-4 py-4 text-xs font-medium text-text-muted"><?php echo e($e->category); ?></td>
<td class="px-4 py-4 font-semibold text-text-heading">Rp <?php echo e(number_format($e->amount,0,',','.')); ?></td>
<td class="px-4 py-4 text-right space-x-2">
    <a href="<?php echo e(route('admin.expenses.edit', $e)); ?>" class="btn-brand text-xs sm:text-sm px-3 py-2 flex items-center gap-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487L19.5 7.125" />
        </svg>
        Edit
    </a>
    <form action="<?php echo e(route('admin.expenses.destroy', $e)); ?>" method="POST" class="inline">
    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
     <button class="btn-icon text-xs btn-icon-danger">
                                     <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                     </svg>
                                 </button>
</form>
</td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
</table>
</div>
<div class="mt-6 flex justify-center"><?php echo e($expenses->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\expenses\index.blade.php ENDPATH**/ ?>