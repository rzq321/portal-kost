<?php $__env->startSection('title', 'Detail Booking ' . $booking->booking_code); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center gap-2 mb-8">
    <a href="<?php echo e(route('admin.bookings.index')); ?>" class="text-xs text-brand-600 hover:text-brand-700 font-medium flex items-center gap-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Booking
    </a>
</div>

<div class="card-professional p-6 sm:p-8 mb-8">
    <div class="section-header mb-6">
        <div>
            <p class="text-[10px] font-mono text-text-muted uppercase"><?php echo e($booking->booking_code); ?></p>
            <h1 class="section-title"><?php echo e($booking->user->name); ?> — Kamar <?php echo e($booking->room->room_number); ?></h1>
            <p class="text-text-muted text-sm"><?php echo e($booking->room->kost->name); ?></p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-[10px] font-bold <?php echo e($booking->statusBadgeClass()); ?>">
                <?php echo e($booking->statusLabel()); ?>

            </span>
            <?php if($booking->status === 'active'): ?>
                <form action="<?php echo e(route('admin.bookings.checkout', $booking)); ?>" method="POST"
                      onsubmit="return confirm('Proses check-out penghuni ini? Status kamar akan kembali menjadi Tersedia.')">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-ghost text-xs sm:text-sm px-3 py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Proses Check-out
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4">
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Email Penyewa:</span>
                <span class="text-text-body"><?php echo e($booking->user->email); ?></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">No. HP / WA:</span>
                <span class="text-text-body"><?php echo e($booking->user->phone ?? '-'); ?></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Catatan Penyewa:</span>
                <span class="text-text-body"><?php echo e($booking->notes ?? '-'); ?></span>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Tanggal Masuk:</span>
                <strong class="text-text-heading"><?php echo e($booking->check_in_date->format('d M Y')); ?></strong>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Durasi Awal:</span>
                <strong class="text-text-heading"><?php echo e($booking->duration_months); ?> Bulan</strong>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-text-muted">Total Awal:</span>
                <strong class="text-brand-700">Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?></strong>
            </div>
            <?php if($booking->next_due_date): ?>
                <div class="flex items-center gap-2">
                    <span class="text-text-muted">Jatuh Tempo Berikutnya:</span>
                    <strong class="text-emerald-700"><?php echo e($booking->next_due_date->format('d M Y')); ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Daftar Bukti Pembayaran untuk Diverifikasi -->
<div class="card-professional p-6 mb-8">
    <div class="section-header mb-6">
        <div>
            <h2 class="section-title">Bukti Pembayaran (<?php echo e($booking->payments->count()); ?>)</h2>
        </div>
    </div>

    <?php if($booking->payments->isEmpty()): ?>
        <p class="text-sm text-slate-500">Penyewa belum mengunggah bukti pembayaran.</p>
    <?php else: ?>
        <div class="space-y-4">
            <?php $__currentLoopData = $booking->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-col lg:flex-row gap-5 justify-between">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <img src="<?php echo e($payment->proof_url); ?>" alt="Bukti Transfer"
                             onclick="openLightbox('<?php echo e($payment->proof_url); ?>', 'Bukti Transfer <?php echo e($booking->booking_code); ?>')"
                             class="w-40 h-40 object-cover rounded-xl border border-slate-300 bg-white cursor-pointer hover:opacity-85 flex-shrink-0">
                        <div class="space-y-1 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold text-slate-900">Rp <?php echo e(number_format($payment->amount, 0, ',', '.')); ?></span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?php echo e($payment->statusBadgeClass()); ?>">
                                    <?php echo e($payment->statusLabel()); ?>

                                </span>
                            </div>
                            <p class="text-xs text-slate-600">Jenis: <strong><?php echo e($payment->payment_type === 'initial' ? 'Pembayaran Awal' : 'Perpanjangan Bulanan'); ?></strong></p>
                            <p class="text-xs text-slate-600">Pengirim: <?php echo e($payment->sender_name); ?> (<?php echo e($payment->sender_bank); ?>)</p>
                            <p class="text-xs text-slate-600">Tanggal Transfer: <?php echo e($payment->transfer_date?->format('d M Y') ?? '-'); ?></p>
                            <p class="text-xs text-indigo-600">*Klik gambar untuk memperbesar</p>
                            <?php if($payment->rejection_reason): ?>
                                <p class="text-xs text-red-600 font-medium pt-1">Alasan Ditolak: <?php echo e($payment->rejection_reason); ?></p>
                            <?php endif; ?>
                            <?php if($payment->verifier): ?>
                                <p class="text-xs text-slate-400">Diproses oleh <?php echo e($payment->verifier->name); ?> (<?php echo e($payment->verified_at?->format('d M Y H:i')); ?>)</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if($payment->status === 'pending'): ?>
                        <div class="flex flex-col gap-3 min-w-[260px]">
                            <form action="<?php echo e(route('admin.payments.approve', $payment)); ?>" method="POST"
                                  onsubmit="return confirm('Verifikasi pembayaran ini sebagai LUNAS?')">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Terima & Verifikasi Lunas
                                </button>
                            </form>

                            <form action="<?php echo e(route('admin.payments.reject', $payment)); ?>" method="POST" class="space-y-2 p-3 rounded-xl bg-white border border-red-200">
                                <?php echo csrf_field(); ?>
                                <input type="text" name="rejection_reason" placeholder="Alasan penolakan (wajib jika ditolak)..." required
                                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 flex items-center justify-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Tolak Bukti Pembayaran
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\bookings\show.blade.php ENDPATH**/ ?>