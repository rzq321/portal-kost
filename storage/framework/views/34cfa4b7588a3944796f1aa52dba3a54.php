<?php $__env->startSection('title', $kost->name . ' - The Tjakra Mulawarman'); ?>

<?php $__env->startSection('metaDescription', 'Kamar kost nyaman di <?php echo e($kost->name); ?>, <?php echo e($kost->city); ?>. Fasilitas lengkap, harga terjangkau, dan booking online mudah. Tersedia <?php echo e($kost->available_rooms_count); ?> kamar kosong. Hubungi via WhatsApp langsung.'); ?>

<?php $__env->startSection('metaKeywords', '<?php echo e($kost->name); ?>, kost <?php echo e($kost->city); ?>, kost murah <?php echo e($kost->city); ?>, kost putra <?php echo e($kost->city); ?>, kost putri <?php echo e($kost->city); ?>, sewa kamar <?php echo e($kost->city); ?>'); ?>

<?php $__env->startSection('ogTitle', '<?php echo e($kost->name); ?> - Kost Nyaman di <?php echo e($kost->city); ?>'); ?>
<?php $__env->startSection('ogDescription', 'Kamar kost nyaman di <?php echo e($kost->name); ?>, <?php echo e($kost->city); ?>. Tersedia <?php echo e($kost->available_rooms_count); ?> kamar kosong.'); ?>
<?php $__env->startSection('ogImage', $kost->cover_url); ?>
<?php $__env->startSection('canonicalUrl', route('portal.show', $kost)); ?>

<?php $__env->startSection('jsonLdBusiness'); ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LodgingBusiness",
    "name": "<?php echo e($kost->name); ?>",
    "url": "<?php echo e(route('portal.show', $kost)); ?>",
    "image": "<?php echo e($kost->cover_url); ?>",
    "telephone": "<?php echo e($kost->whatsapp_number ?? '+62-817-7060-9164'); ?>",
    "priceRange": "<?php echo e($kost->min_price ? 'Rp ' . number_format($kost->min_price, 0, ',', '.') . '/bln' : 'Kontak'); ?>",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo e($kost->address); ?>",
        "addressLocality": "<?php echo e($kost->city); ?>",
        "addressRegion": "Jawa Tengah",
        "postalCode": "50241",
        "addressCountry": "ID"
    },
    "geo": {
        "@type": "GeoCoordinates",
        "latitude": -6.9749,
        "longitude": 110.4127
    },
    "amenityFeature": [
        <?php echo e($kost->facilities ? implode(',' , array_map(fn($f) => '{"@type":"LocationFeatureSpecification","name":"' . $f . '"}', $kost->facilities)) : ''); ?>

    ],
    "hasMap": "<?php echo e($kost->googleMapsUrl()); ?>",
    "sameAs": []
}
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-container py-8 lg:py-12 pb-24 lg:pb-12">
    <div class="mb-6 flex items-center gap-2">
        <a href="<?php echo e(route('portal.index')); ?>" class="text-xs text-text-muted hover:text-brand-600 transition-colors">Beranda</a>
        <span class="text-xs text-text-muted">/</span>
        <span class="text-xs font-medium text-text-heading"><?php echo e($kost->name); ?></span>
    </div>

    <!-- Header & Gallery -->
    <div class="card-professional p-6 md:p-8 mb-8">
        <div class="flex flex-wrap items-start justify-between gap-6 mb-6">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold text-white <?php echo e($kost->typeBadgeClass()); ?>">
                        <?php echo e($kost->typeLabel()); ?>

                    </span>
                    <?php if($kost->available_rooms_count > 0): ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold text-emerald-700 bg-emerald-50">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <?php echo e($kost->available_rooms_count); ?> kamar tersedia
                        </span>
                    <?php endif; ?>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-text-heading mb-2"><?php echo e($kost->name); ?></h1>
                <p class="text-text-muted text-sm"><?php echo e($kost->address); ?> — <?php echo e($kost->city); ?></p>
            </div>

            <div class="text-right hidden sm:block">
                <p class="text-[10px] font-medium text-text-muted uppercase">Rekening Pembayaran</p>
                <p class="text-sm font-semibold text-text-heading"><?php echo e($kost->bank_name); ?> - <?php echo e($kost->bank_account_number); ?></p>
                <p class="text-[10px] text-text-muted">a.n. <?php echo e($kost->bank_account_holder); ?></p>
                <a href="<?php echo e($kost->googleMapsUrl()); ?>" target="_blank" class="mt-3 inline-flex items-center gap-1 text-xs text-brand-600 hover:text-brand-700 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Lihat di Google Maps
                </a>
            </div>
        </div>

        <div class="w-full h-64 rounded-xl overflow-hidden border border-surface-200 soft-shadow mb-6">
            <iframe src="https://www.google.com/maps?q=<?php echo e(urlencode($kost->address.' '.$kost->city.', Semarang, Jawa Tengah')); ?>&output=embed" width="100%" height="100%" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-full object-cover"></iframe>
        </div>

        <?php if($kost->images->isNotEmpty()): ?>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                <?php $__currentLoopData = $kost->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="<?php echo e($index === 0 ? 'col-span-2 row-span-2' : ''); ?> relative aspect-[16/10] rounded-xl overflow-hidden"
                         data-lightbox-src="<?php echo e($image->url); ?>" data-lightbox-caption="<?php echo e($kost->name); ?>">
                        <img src="<?php echo e($image->url); ?>" alt="<?php echo e($kost->name); ?>" class="w-full h-full object-cover">
                        <?php if($image->is_cover): ?>
                            <span class="absolute bottom-2 left-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded">Foto Utama</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="aspect-[16/6] rounded-xl overflow-hidden mb-6 bg-surface-100">
                <img src="<?php echo e($kost->cover_url); ?>" alt="<?php echo e($kost->name); ?>" class="w-full h-full object-cover">
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-surface-200">
            <div class="md:col-span-2 space-y-5">
                <div>
                    <h2 class="font-bold text-lg text-text-heading mb-2">Deskripsi Kost</h2>
                    <p class="text-text-body text-sm leading-relaxed whitespace-pre-line"><?php echo e($kost->description); ?></p>
                </div>

                <?php if($kost->rules): ?>
                    <div>
                        <h2 class="font-bold text-lg text-text-heading mb-2">Peraturan Kost</h2>
                        <p class="text-text-body text-sm leading-relaxed whitespace-pre-line"><?php echo e($kost->rules); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <h2 class="font-bold text-lg text-text-heading mb-3">Fasilitas Umum</h2>
                <?php if(!empty($kost->facilities)): ?>
                    <div class="flex flex-wrap gap-2">
                        <?php $__currentLoopData = $kost->facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge-available">
                                <?php echo e($facility); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-text-muted">Belum ada daftar fasilitas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Contact & WhatsApp Consultation -->
    <div class="card-professional p-6 sm:p-8 mb-8">
        <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-text-heading mb-2">Konsultasi Langsung via WhatsApp</h2>
                <p class="text-text-muted text-sm">Ada pertanyaan tentang kamar, fasilitas, atau ketersediaan? Chat langsung dengan pemilik kost.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <?php if($kost->whatsapp_number): ?>
                    <a href="<?php echo e($kost->whatsappUrl('Halo, saya tertarik dengan kamar di ' . $kost->name . '.')); ?>" target="_blank" class="whatsapp-btn w-full sm:w-auto flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        Chat WhatsApp Langsung
                    </a>
                <?php else: ?>
                    <button class="btn-brand w-full sm:w-auto disabled:opacity-60 disabled:pointer-events-none" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        WhatsApp Tidak Tersedia
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-6 pt-6 border-t border-surface-200">
            <form id="whatsappConsultForm" onsubmit="sendWhatsAppConsultation(event)" class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-field">
                        <label class="form-label">
                            Nama Lengkap
                            <span class="form-required">*</span>
                        </label>
                        <input type="text" name="name" placeholder="Contoh: Budi Santoso" required
                               class="input-professional <?php echo e($errors->has('name') ? 'input-error' : ''); ?>">
                    </div>
                    <div class="form-field">
                        <label class="form-label">
                            Nomor WhatsApp / HP
                            <span class="form-required">*</span>
                        </label>
                        <input type="tel" name="phone" placeholder="0812xxxxxxxx" required
                               class="input-professional <?php echo e($errors->has('phone') ? 'input-error' : ''); ?>">
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label">
                        Pesan Konsultasi
                        <span class="form-required">*</span>
                    </label>
                    <textarea name="message" rows="4"
                              placeholder="Halo, saya ingin bertanya tentang kamar di <?php echo e($kost->name); ?>..."
                              class="textarea-professional" required></textarea>
                    <p class="form-hint">Pesan akan dikirim langsung ke WhatsApp pemilik kost.</p>
                </div>

                <button type="submit" class="whatsapp-btn w-full sm:w-auto flex items-center justify-center gap-2 py-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                    </svg>
                    Kirim Konsultasi via WhatsApp
                </button>
            </form>
        </div>
    </div>

    <!-- Rooms -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-text-heading mb-6">Pilihan Kamar (<?php echo e($kost->rooms->count()); ?>)</h2>

        <?php if($kost->rooms->isEmpty()): ?>
            <div class="card-professional p-10 text-center">
                <p class="text-text-muted mb-4">Belum ada kamar yang terdaftar di kost ini.</p>
                <a href="<?php echo e(route('portal.index')); ?>" class="btn-ghost text-xs">
                    Kembali ke daftar kost
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-5">
                <?php $__currentLoopData = $kost->rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="card-hover flex flex-col md:flex-row gap-6">
                        <div class="w-full md:w-80 flex-shrink-0 space-y-3">
                            <div class="aspect-[4/3] bg-surface-100 rounded-xl overflow-hidden relative">
                                <img src="<?php echo e($room->primary_image_url); ?>" alt="Kamar <?php echo e($room->room_number); ?>" class="w-full h-full object-cover">
                                <div class="absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/70 to-transparent">
                                    <span class="text-white text-xs font-semibold">Lihat foto</span>
                                </div>
                            </div>
                            <?php if($room->images->count() > 1): ?>
                                <div class="flex gap-2 overflow-x-auto pb-1">
                                    <?php $__currentLoopData = $room->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <img src="<?php echo e($img->url); ?>" alt="Detail kamar"
                                             class="w-12 h-12 rounded-lg object-cover border border-surface-200 cursor-pointer hover:opacity-80 flex-shrink-0">
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                                    <div>
                                        <h3 class="text-lg font-bold text-text-heading">Kamar <?php echo e($room->room_number); ?> — <?php echo e($room->room_type); ?></h3>
                                        <?php if($room->size): ?>
                                            <p class="text-xs text-text-muted">Ukuran: <?php echo e($room->size); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold text-white <?php echo e($room->statusBadgeClass()); ?>">
                                        <?php echo e($room->statusLabel()); ?>

                                    </span>
                                </div>

                                <?php if($room->description): ?>
                                    <p class="text-text-body text-sm mb-4 leading-relaxed"><?php echo e($room->description); ?></p>
                                <?php endif; ?>

                                <?php if(!empty($room->facilities)): ?>
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        <?php $__currentLoopData = $room->facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge-available">
                                                <?php echo e($fac); ?>

                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="pt-4 border-t border-surface-200 flex flex-col sm:flex-row items-center sm:items-center justify-between gap-4">
                                <div>
                                    <span class="text-2xl font-bold text-brand-700">Rp <?php echo e(number_format($room->price_per_month, 0, ',', '.')); ?></span>
                                    <span class="text-xs text-text-muted">/ bulan</span>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                                    <?php if($room->isAvailable()): ?>
                                        <?php if(auth()->guard()->check()): ?>
                                            <?php if(!auth()->user()->isAdmin()): ?>
                                            <a href="<?php echo e(route('user.bookings.create', $room)); ?>"
                                               class="btn-brand w-full sm:w-auto text-sm flex items-center justify-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Booking Kamar Ini
                                            </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <a href="<?php echo e(route('user.bookings.create', $room)); ?>"
                                               class="btn-brand w-full sm:w-auto text-sm flex items-center justify-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Masuk untuk Booking
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-xs text-text-muted italic">Kamar sedang tidak tersedia</span>
                                    <?php endif; ?>
                                    <a href="<?php echo e(route('portal.room.show', [$kost, $room])); ?>"
                                       class="btn-ghost text-xs sm:text-sm px-3 py-2 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0l-8 8-4-4m6 2z" />
                                        </svg>
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>

<?php $__env->startPush('whatsapp_fab'); ?>
<?php if($kost->whatsapp_number): ?>
    <a href="<?php echo e($kost->whatsappUrl('Halo, saya ingin berkonsultasi tentang kamar di ' . $kost->name . '.')); ?>" target="_blank" class="whatsapp-fab" title="Konsultasi WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
        </svg>
    </a>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function sendWhatsAppConsultation(e) {
        e.preventDefault();
        const form = e.target;
        const nameInput = form.querySelector('input[name="name"]');
        const phoneInput = form.querySelector('input[name="phone"]');
        const messageInput = form.querySelector('textarea[name="message"]');
        const name = nameInput.value.trim();
        const userPhone = phoneInput.value.trim();
        const message = messageInput.value.trim();
        const phone = "<?php echo e($kost->whatsapp_number ?? ''); ?>";
        const kostName = "<?php echo e(addslashes($kost->name)); ?>";

        if (!phone) {
            alert('Nomor WhatsApp pemilik kost belum tersedia.');
            return;
        }
        if (!name || !userPhone || !message) {
            alert('Harap isi semua field yang wajib diisi.');
            return;
        }

        let cleanPhone = phone.replace(/[^0-9]/g, '');
        if (cleanPhone.startsWith('0')) {
            cleanPhone = '62' + cleanPhone.substring(1);
        } else if (!cleanPhone.startsWith('62')) {
            cleanPhone = '62' + cleanPhone;
        }

        const finalMessage = 'Halo, saya ' + name + ' (' + userPhone + '). ' + (message !== '' ? message : 'Saya ingin berkonsultasi tentang kamar di ' + kostName + '.');
        const url = 'https://wa.me/' + cleanPhone + '?text=' + encodeURIComponent(finalMessage);

        window.open(url, '_blank');
        form.reset();
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('jsonLdBreadcrumbs'); ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Beranda",
            "item": "<?php echo e(url('/')); ?>"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Daftar Kost",
            "item": "<?php echo e(route('portal.index')); ?>"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "<?php echo e($kost->name); ?>",
            "item": "<?php echo e(route('portal.show', $kost)); ?>"
        }
    ]
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views/portal/show.blade.php ENDPATH**/ ?>