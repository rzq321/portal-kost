<?php $__env->startSection('title', 'Booking & Verifikasi - Admin The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="section-header">
        <div>
            <h1 class="section-title">Booking, Verifikasi Bayar &amp; Penghuni</h1>
            <p class="section-subtitle">Periksa bukti transfer dari penyewa, verifikasi pembayaran, dan kelola penghuni aktif.</p>
        </div>
    </div>

<form action="<?php echo e(route('admin.bookings.index')); ?>" method="GET" class="card-professional p-5 mb-8 flex flex-wrap gap-3">
    <?php
        $statuses = [
            '' => 'Semua Status',
            'has_pending_payment' => 'Ada Pembayaran Pending',
            'waiting_verification' => 'Menunggu Verifikasi Awal',
            'active' => 'Penghuni Aktif',
            'pending_payment' => 'Belum Upload Bukti',
            'rejected' => 'Ditolak',
            'completed' => 'Selesai / Check-out',
        ];
    ?>
    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.bookings.index', $key ? ['status' => $key] : [])); ?>"
           class="px-3 py-1.5 rounded-xl text-xs font-semibold border border-surface-200 <?php echo e(request('status', '') === $key ? 'bg-brand-50 text-brand-700 border-brand-300 font-medium' : 'text-text-body hover:bg-surface-50 hover:text-brand transition-colors'); ?>">
            <?php echo e($label); ?>

        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</form>

    <div class="card-professional overflow-hidden">
        <div class="table-mobile overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
                <tr>
                    <th class="px-4 py-4">Kode</th>
                    <th class="px-4 py-4">Penyewa</th>
                    <th class="px-4 py-4">Kost & Kamar</th>
                    <th class="px-4 py-4">Masuk / Jatuh Tempo</th>
                    <th class="px-4 py-4">Status</th>
                    <th class="px-4 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-200">
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-surface-50 transition-colors">
                        <td class="px-4 py-4 font-mono text-xs text-text-muted"><?php echo e($booking->booking_code); ?></td>
                        <td class="px-4 py-4">
                            <p class="font-bold text-text-heading"><?php echo e($booking->user->name); ?></p>
                            <p class="text-xs text-text-muted"><?php echo e($booking->user->phone ?? $booking->user->email); ?></p>
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-medium text-text-body"><?php echo e($booking->room->kost->name); ?></p>
                            <p class="text-xs text-text-muted">Kamar <?php echo e($booking->room->room_number); ?> &bull; Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?></p>
                        </td>
                        <td class="px-4 py-4 text-xs">
                            <p class="text-text-body">Masuk: <?php echo e($booking->check_in_date->format('d M Y')); ?></p>
                            <?php if($booking->next_due_date): ?>
                                <p class="text-emerald-700 font-medium">Tempo: <?php echo e($booking->next_due_date->format('d M Y')); ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($booking->statusBadgeClass()); ?>">
                                <?php echo e($booking->statusLabel()); ?>

                            </span>
                        </td>
                        <td class="px-4 py-4 text-right space-x-2 whitespace-nowrap">
                            <?php if($booking->status === 'active' && $booking->whatsappReminderUrl()): ?>
                                <a href="<?php echo e($booking->whatsappReminderUrl()); ?>" target="_blank"
                                   class="btn-ghost text-xs sm:text-sm px-3 py-2 text-emerald-700 hover:bg-emerald-50 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                    </svg>
                                    WA Pengingat
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('admin.bookings.show', $booking)); ?>"
                               class="btn-brand text-xs sm:text-sm px-3 py-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Detail & Verifikasi
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-text-muted">Belum ada data booking.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex justify-center"><?php echo e($bookings->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\bookings\index.blade.php ENDPATH**/ ?>