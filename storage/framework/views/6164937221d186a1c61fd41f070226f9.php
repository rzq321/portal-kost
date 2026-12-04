<?php $__env->startSection('title', 'Dashboard Admin - The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="section-header">
        <div>
            <h1 class="section-title">Dashboard Manajemen Kost</h1>
            <p class="section-subtitle">Ringkasan properti, ketersediaan kamar, dan pembayaran yang perlu diverifikasi.</p>
        </div>
        <a href="<?php echo e(route('admin.kosts.create')); ?>" class="btn-brand text-xs sm:text-sm px-4 py-2">
            Tambah Kost
        </a>
    </div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
    <div class="card-professional p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider">Total Rumah Kost</p>
                <p class="text-2xl font-bold text-text-heading mt-1"><?php echo e($stats['total_kosts']); ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="card-professional p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider">Total Kamar</p>
                <p class="text-2xl font-bold text-text-heading mt-1"><?php echo e($stats['total_rooms']); ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-surface-200 flex items-center justify-center text-text-muted">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1H6a1 1 0 01-1-1V6a1 1 0 011-1h2" />
                </svg>
            </div>
        </div>
    </div>
    <div class="card-professional p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider">Penghuni Aktif</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1"><?php echo e($stats['active_tenants']); ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="card-professional p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider">Jatuh Tempo Lewat</p>
                <p class="text-2xl font-bold text-rose-700 mt-1"><?php echo e($stats['overdue_tenants']); ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="card-professional p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider">Menunggu Verifikasi Bayar</p>
                <p class="text-2xl font-bold text-brand-700 mt-1"><?php echo e($stats['pending_payments']); ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
            </div>
        </div>
    </div>
    <div class="card-professional p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider">Pengeluaran (Bulan Ini)</p>
                <p class="text-2xl font-bold text-rose-700 mt-1">Rp <?php echo e(number_format($stats['monthly_expense'], 0, ',', '.')); ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 6L9 12.75l4.306-4.307a11.95 11.95 0 015.814 5.519l2.74 1.22m0 0l-5.94 2.281m5.94-2.28l-2.28-5.941" />
                </svg>
            </div>
        </div>
    </div>
    <div class="card-professional p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-text-muted uppercase tracking-wider">Profit (Bulan Ini)</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">Rp <?php echo e(number_format($stats['monthly_income'] - $stats['monthly_expense'], 0, ',', '.')); ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.281m5.94 2.28l-2.28 5.941" />
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="card-professional p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-bold text-text-heading">Grafik Pemasukan 6 Bulan Terakhir</h2>
            <p class="text-xs text-text-muted">Pendapatan dan pengeluaran per bulan</p>
        </div>
        <a href="<?php echo e(route('admin.export.bookings')); ?>" class="btn-ghost text-xs sm:text-sm px-3 py-2">
            Export Data Booking
        </a>
    </div>
    <div class="h-64">
        <canvas id="incomeChart" height="120"></canvas>
    </div>
</div>

<!-- Pengeluaran per Kategori -->
<div class="card-professional p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-bold text-text-heading">Pengeluaran per Kategori</h2>
        <a href="<?php echo e(route('admin.expenses.index')); ?>" class="text-xs text-brand-600 hover:underline font-medium flex items-center gap-1">
            Lihat Semua Pengeluaran
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="h-64">
            <canvas id="expenseCategoryChart" height="200"></canvas>
        </div>
        <div class="space-y-3">
            <?php if($expenseByCategory->isEmpty()): ?>
                <p class="text-text-muted text-sm">Belum ada data pengeluaran.</p>
            <?php else: ?>
                <?php $totalExpense = $expenseByCategory->sum('total'); ?>
                <?php $__currentLoopData = $expenseByCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-3 rounded-lg border border-surface-200 bg-surface-50">
                        <div>
                            <span class="text-sm font-medium text-text-heading"><?php echo e($item->category); ?></span>
                            <p class="text-xs text-text-muted">Rp <?php echo e(number_format($item->total, 0, ',', '.')); ?></p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-text-heading">
                                <?php if($totalExpense > 0): ?>
                                    <?php echo e(number_format(($item->total / $totalExpense) * 100, 1)); ?>%
                                <?php else: ?>
                                    0%
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card-professional p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-bold text-text-heading">Bukti Pembayaran Menunggu Verifikasi</h2>
        <a href="<?php echo e(route('admin.bookings.index')); ?>" class="text-xs text-brand-600 hover:underline font-medium flex items-center gap-1">
            Lihat Semua Booking
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <?php if($pendingPayments->isEmpty()): ?>
        <div class="text-center py-8">
            <div class="w-12 h-12 mx-auto rounded-full bg-surface-100 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <p class="text-sm text-text-muted">Tidak ada bukti pembayaran yang menunggu verifikasi saat ini.</p>
        </div>
    <?php else: ?>
        <div class="table-mobile overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
                    <tr>
                        <th class="px-4 py-4">Kode Booking</th>
                        <th class="px-4 py-4">Penyewa</th>
                        <th class="px-4 py-4">Kost & Kamar</th>
                        <th class="px-4 py-4">Nominal</th>
                        <th class="px-4 py-4">Bukti Bayar</th>
                        <th class="px-4 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-200">
                    <?php $__currentLoopData = $pendingPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="group hover:bg-surface-50 transition-colors">
                            <td class="px-4 py-4 font-mono text-xs text-text-muted"><?php echo e($payment->booking->booking_code); ?></td>
                            <td class="px-4 py-4 font-medium text-text-heading"><?php echo e($payment->booking->user->name); ?></td>
                            <td class="px-4 py-4 text-text-body">
                                <?php echo e($payment->booking->room->kost->name); ?><br>
                                <span class="text-xs text-text-muted">Kamar <?php echo e($payment->booking->room->room_number); ?></span>
                            </td>
                            <td class="px-4 py-4 font-semibold text-text-heading">Rp <?php echo e(number_format($payment->amount, 0, ',', '.')); ?></td>
                            <td class="px-4 py-4">
                                <img src="<?php echo e($payment->proof_url); ?>" alt="Bukti"
                                     class="w-10 h-10 rounded-lg object-cover border border-surface-200 soft-shadow">
                            </td>
                            <td class="px-4 py-4 text-right">
                                <a href="<?php echo e(route('admin.bookings.show', $payment->booking)); ?>"
                                   class="btn-brand text-xs sm:text-sm px-3 py-2">
                                    Periksa & Verifikasi
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Penghuni Jatuh Tempo -->
<div class="card-professional p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-bold text-text-heading">Peringatan: Sewa Jatuh Tempo</h2>
        <a href="<?php echo e(route('admin.bookings.index', ['status' => 'active'])); ?>" class="text-xs text-brand-600 hover:underline font-medium flex items-center gap-1">
            Lihat Semua Penghuni
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <?php if($overdueBookings->isEmpty()): ?>
        <div class="text-center py-8">
            <div class="w-12 h-12 mx-auto rounded-full bg-surface-100 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-sm text-text-muted">Tidak ada penghuni dengan sewa yang jatuh tempo.</p>
        </div>
    <?php else: ?>
        <div class="table-mobile overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs font-medium text-text-muted uppercase bg-surface-50 border-b border-surface-200">
                    <tr>
                        <th class="px-4 py-4">Kode Booking</th>
                        <th class="px-4 py-4">Penyewa</th>
                        <th class="px-4 py-4">Kost & Kamar</th>
                        <th class="px-4 py-4">Jatuh Tempo</th>
                        <th class="px-4 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-200">
                    <?php $__currentLoopData = $overdueBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="group hover:bg-rose-50 transition-colors">
                            <td class="px-4 py-4 font-mono text-xs text-text-muted"><?php echo e($booking->booking_code); ?></td>
                            <td class="px-4 py-4 font-medium text-text-heading"><?php echo e($booking->user->name); ?></td>
                            <td class="px-4 py-4 text-text-body">
                                <?php echo e($booking->room->kost->name); ?><br>
                                <span class="text-xs text-text-muted">Kamar <?php echo e($booking->room->room_number); ?></span>
                            </td>
                            <td class="px-4 py-4 font-semibold text-rose-700">
                                <?php echo e($booking->next_due_date->format('d M Y')); ?>

                            </td>
                            <td class="px-4 py-4 text-right">
                                <a href="<?php echo e(route('admin.bookings.show', $booking)); ?>"
                                   class="btn-brand text-xs sm:text-sm px-3 py-2">
                                    Tangani
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('incomeChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(collect($monthlyIncome)->pluck('label'), 15, 512) ?>,
            datasets: [
                {
                    label: 'Pemasukan (Rp)',
                    data: <?php echo json_encode(collect($monthlyIncome)->pluck('value'), 15, 512) ?>,
                    borderColor: 'rgba(34, 197, 94, 1)',
                    backgroundColor: 'rgba(34, 197, 94, 0.2)',
                    tension: 0.3
                },
                {
                    label: 'Pengeluaran (Rp)',
                    data: <?php echo json_encode($monthlyExpense, 15, 512) ?>,
                    borderColor: 'rgba(239, 68, 68, 1)',
                    backgroundColor: 'rgba(239, 68, 68, 0.2)',
                    tension: 0.3
                }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    const categoryCtx = document.getElementById('expenseCategoryChart');
    if (categoryCtx) {
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($expenseByCategory->pluck('category'), 15, 512) ?>,
                datasets: [{
                    data: <?php echo json_encode($expenseByCategory->pluck('total'), 15, 512) ?>,
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(6, 182, 212, 0.8)',
                    ],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                let label = ctx.label || '';
                                let value = ctx.parsed || 0;
                                let total = ctx.chart._metasets[0].total;
                                let percentage = Math.round((value / total) * 100);
                                return label + ': Rp ' + value.toLocaleString('id-ID') + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>