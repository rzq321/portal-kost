<?php $__env->startSection('title', 'Kamar ' . $room->room_number . ' - ' . $kost->name . ' - The Tjakra Mulawarman'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-container py-8 lg:py-12 pb-24 lg:pb-12">
    <!-- Breadcrumb -->
    <div class="mb-6 flex items-center gap-2">
        <a href="<?php echo e(route('portal.index')); ?>" class="text-xs text-text-muted hover:text-brand-600 transition-colors">Kost</a>
        <span class="text-xs text-text-muted">/</span>
        <a href="<?php echo e(route('portal.show', $kost)); ?>" class="text-xs text-text-muted hover:text-brand-600 transition-colors"><?php echo e($kost->name); ?></a>
        <span class="text-xs text-text-muted">/</span>
        <span class="text-xs font-medium text-text-heading">Kamar <?php echo e($room->room_number); ?></span>
    </div>

    <!-- Kost Header & Map -->
    <div class="card-professional p-6 sm:p-8 mb-8">
        <div class="flex flex-wrap items-start justify-between gap-6 mb-6">
            <div class="flex-1">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-100 text-brand-700 text-xs font-semibold mb-4">
                    <?php echo e($kost->typeLabel()); ?>

                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-text-heading mb-2"><?php echo e($kost->name); ?></h1>
                <p class="text-text-muted text-sm"><?php echo e($kost->address); ?>, <?php echo e($kost->city); ?></p>
                <div class="flex items-center gap-3 mt-3">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold text-emerald-700 bg-emerald-50">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <?php echo e($kost->available_rooms_count); ?> kamar tersedia
                    </span>
                    <a href="<?php echo e($kost->googleMapsUrl()); ?>" target="_blank" class="btn-ghost text-xs sm:text-sm px-3 py-2 flex items-center gap-1 hover:text-brand-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Buka di Google Maps
                    </a>
                </div>
            </div>

            <div class="text-right hidden sm:block">
                <p class="text-[10px] font-medium text-text-muted uppercase">Rekening Pembayaran</p>
                <p class="text-sm font-semibold text-text-heading"><?php echo e($kost->bank_name); ?> - <?php echo e($kost->bank_account_number); ?></p>
                <p class="text-[10px] text-text-muted">a.n. <?php echo e($kost->bank_account_holder); ?></p>
            </div>
        </div>

        <!-- Map -->
        <div class="w-full h-64 rounded-xl overflow-hidden border border-surface-200 soft-shadow mb-6">
            <iframe src="https://www.google.com/maps?q=<?php echo e(urlencode($kost->name . ' ' . $kost->address . ' ' . $kost->city)); ?>&output=embed" width="100%" height="100%" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-full object-cover"></iframe>
        </div>

        <!-- Gallery -->
        <?php if($room->images->isNotEmpty()): ?>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                <?php $__currentLoopData = $room->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="<?php echo e($index === 0 ? 'col-span-2 row-span-2' : ''); ?> relative aspect-[16/10] rounded-xl overflow-hidden"
                         data-lightbox-src="<?php echo e($image->url); ?>" data-lightbox-caption="Kamar <?php echo e($room->room_number); ?> - <?php echo e($kost->name); ?>">
                        <img src="<?php echo e($image->url); ?>" alt="Kamar <?php echo e($room->room_number); ?>" class="w-full h-full object-cover">
                        <?php if($index === 0): ?>
                            <span class="absolute bottom-2 left-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded">Foto Utama</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="aspect-[16/6] rounded-xl overflow-hidden mb-6 bg-surface-100">
                <img src="<?php echo e($room->primary_image_url); ?>" alt="Kamar <?php echo e($room->room_number); ?>" class="w-full h-full object-cover">
            </div>
        <?php endif; ?>

        <!-- Room Details -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-surface-200">
            <div class="md:col-span-2 space-y-5">
                <div>
                    <h2 class="font-bold text-lg text-text-heading mb-2">Deskripsi Kamar</h2>
                    <p class="text-text-body text-sm leading-relaxed whitespace-pre-line"><?php echo e($room->description ?? 'Tidak ada deskripsi kamar yang tersedia.'); ?></p>
                </div>

                <?php if(!empty($room->facilities)): ?>
                    <div>
                        <h2 class="font-bold text-lg text-text-heading mb-2">Fasilitas Kamar</h2>
                        <div class="flex flex-wrap gap-2">
                            <?php $__currentLoopData = $room->facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="badge-available">
                                    <?php echo e($fac); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="space-y-5">
                <div class="p-5 rounded-xl border border-surface-200 bg-surface-50">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-medium text-text-muted uppercase">Harga Sewa</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?php echo e($room->statusBadgeClass()); ?>">
                            <?php echo e($room->statusLabel()); ?>

                        </span>
                    </div>
                    <p class="text-3xl font-bold text-text-heading mt-1">Rp <?php echo e(number_format($room->price_per_month, 0, ',', '.')); ?> <span class="text-sm font-normal text-text-muted">/ bulan</span></p>
                    <?php if($room->size): ?>
                        <p class="text-xs text-text-muted">Ukuran: <?php echo e($room->size); ?></p>
                    <?php endif; ?>
                    <p class="text-xs text-text-muted">Tipe: <?php echo e($room->room_type); ?></p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(!auth()->user()->isAdmin()): ?>
                            <?php if($room->isAvailable()): ?>
                                <a href="<?php echo e(route('user.bookings.create', $room)); ?>"
                                   class="btn-brand w-full sm:w-auto text-sm flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Booking Kamar Ini
                                </a>
                            <?php else: ?>
                                <button class="btn-brand w-full sm:w-auto text-sm flex items-center justify-center gap-2" disabled>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Kamar Tidak Tersedia
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo e(route('user.bookings.create', $room)); ?>"
                               class="btn-brand w-full sm:w-auto text-sm flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Masuk untuk Booking
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"
                           class="btn-brand w-full sm:w-auto text-sm flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Masuk untuk Booking
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e($kost->whatsappUrl('Halo, saya tertarik dengan kamar ' . $room->room_number . ' di ' . $kost->name . '.')); ?>" target="_blank"
                       class="whatsapp-btn w-full sm:w-auto flex items-center justify-center gap-2 py-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        Chat WhatsApp Pemilik
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\portal\room\show.blade.php ENDPATH**/ ?>