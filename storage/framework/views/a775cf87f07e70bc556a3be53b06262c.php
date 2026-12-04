<?php $__env->startSection('title', 'The Tjakra Mulawarman - Cari & Booking Rumah Kost Nyaman'); ?>

<?php $__env->startSection('metaDescription', 'Tempat kost nyaman dan strategis di Semarang. Fasilitas lengkap, harga terjangkau, dan booking online mudah. Cari kamar kost Anda sekarang di The Tjakra Mulawarman.'); ?>

<?php $__env->startSection('metaKeywords', 'kost, kost murah, kost semarang, kost putra, kost putri, kost campur, sewa kamar, booking kost, properti kos'); ?>

<?php $__env->startSection('ogTitle', 'The Tjakra Mulawarman - Cari & Booking Rumah Kost Nyaman'); ?>
<?php $__env->startSection('ogDescription', 'Tempat kost nyaman dan strategis di Semarang. Fasilitas lengkap, harga terjangkau, dan booking online mudah.'); ?>
<?php $__env->startSection('ogImage', asset('images/og-default.jpg')); ?>

<?php $__env->startSection('jsonLdOrganization'); ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "The Tjakra Mulawarman",
    "url": "<?php echo e(url('/')); ?>",
    "logo": "<?php echo e(asset('images/logo.png')); ?>",
    "sameAs": [],
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+62-812-3456-7890",
        "contactType": "customer service",
        "availableLanguage": ["Indonesian", "English"]
    },
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Jl. Raya Tjakra Mulawarman",
        "addressLocality": "Semarang",
        "addressRegion": "Jawa Tengah",
        "postalCode": "50241",
        "addressCountry": "ID"
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('jsonLdWebsite'); ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "The Tjakra Mulawarman",
    "url": "<?php echo e(url('/')); ?>",
    "potentialAction": {
        "@type": "SearchAction",
        "target": "<?php echo e(route('portal.index')); ?>?q={search_term}",
        "query-input": "required name=search_term"
    }
}
</script>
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
        }
    ]
}
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="bg-white py-12 lg:py-16 border-b border-surface-200">
    <div class="page-container">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-100 text-brand-700 text-xs font-semibold mb-4">
                    Tersedia Sekarang
                </span>
                <h1 class="text-3xl sm:text-4xl font-bold text-text-heading mb-4 tracking-tight">
                    Temukan Kost Nyaman <br><span class="text-brand">Siap Huni</span>
                </h1>
                <p class="text-text-body text-lg max-w-md mb-6 leading-relaxed">
                    Lihat foto detail kamar, cek ketersediaan secara langsung, pesan online, dan unggah bukti pembayaran dengan mudah.
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="<?php echo e(route('portal.index')); ?>" class="btn-brand">
                        Cari Rumah Kost
                    </a>
                    <a href="<?php echo e(route('portal.index')); ?>" class="btn-outline">
                        Lihat Semua Properti
                    </a>
                </div>
            </div>
            <div class="relative">
                <?php if($featured): ?>
                    <div class="aspect-[4/3] rounded-xl overflow-hidden soft-shadow border border-surface-200">
                        <img src="<?php echo e($featured->cover_url); ?>" alt="<?php echo e($featured->name); ?>" class="w-full h-full object-cover object-center">
                    </div>
                    <div class="absolute -bottom-6 left-0 right-0 bg-white rounded-xl soft-shadow p-4 sm:p-6 flex items-center gap-4 sm:gap-6 -translate-y-1/2 border border-surface-200">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-surface-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <img src="<?php echo e($featured->cover_url); ?>" alt="<?php echo e($featured->name); ?> Cover" class="w-full h-full object-cover object-center">
                        </div>
                        <div>
                            <h3 class="font-bold text-text-heading sm:text-lg"><?php echo e($featured->name); ?></h3>
                            <p class="text-xs text-text-muted sm:text-sm"><?php echo e($featured->address); ?>, <?php echo e($featured->city); ?></p>
                        </div>
                        <a href="<?php echo e(route('portal.show', $featured)); ?>" class="ml-auto flex items-center gap-1 text-xs sm:text-sm text-brand-600 hover:text-brand-700 font-medium">
                            Lihat Detail
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 sm:h-3.5 sm:w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="aspect-[4/3] rounded-xl overflow-hidden soft-shadow border border-surface-200 bg-surface-100 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L8 14m-2-4l4.586-4.586a2 2 0 012.828 0L8 10M4 16l4.586-4.586a2 2 0 012.828 0L8 14m-2-4l4.586-4.586a2 2 0 012.828 0L8 10m-4 4l4.586-4.586a2 2 0 012.828 0L8 14" />
                        </svg>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Search Filter -->
<section class="bg-surface-50 py-10">
    <div class="page-container">
        <form action="<?php echo e(route('portal.index')); ?>" method="GET" class="card-professional p-6 md:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="lg:col-span-2">
                <div class="form-field">
                    <label class="form-label">Cari kost atau lokasi</label>
                    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Nama kost, kota, atau daerah..."
                           class="input-professional">
                </div>
            </div>
            <div class="form-field">
                <label class="form-label">Tipe Kost</label>
                <select name="type" class="select-professional">
                    <option value="">Semua Tipe</option>
                    <option value="putra" <?php if(request('type') === 'putra'): echo 'selected'; endif; ?>>Kost Putra</option>
                    <option value="putri" <?php if(request('type') === 'putri'): echo 'selected'; endif; ?>>Kost Putri</option>
                    <option value="campur" <?php if(request('type') === 'campur'): echo 'selected'; endif; ?>>Kost Campur</option>
                </select>
            </div>
            <div class="form-field">
                <label class="form-label">Kota</label>
                <select name="city" class="select-professional">
                    <option value="">Semua Kota</option>
                    <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($city); ?>" <?php if(request('city') === $city): echo 'selected'; endif; ?>><?php echo e($city); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-brand w-full">
                    Cari Kost
                </button>
            </div>
            <div class="lg:col-span-2 flex flex-col sm:flex-row gap-3 sm:items-end">
                <div class="form-field mb-0">
                    <div class="form-field flex items-center gap-2 mt-2 sm:mt-6">
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="available_only" value="1" <?php if(request('available_only')): echo 'checked'; endif; ?> class="form-checkbox">
                            <span>Tersedia kamar kosong</span>
                        </label>
                    </div>
                    <div class="form-field flex items-center gap-2 mt-2">
                        <label class="flex items-center gap-2 text-xs text-text-muted">
                            <span>Harga Maks / Bulan:</span>
                            <input type="number" name="max_price" value="<?php echo e(request('max_price')); ?>" placeholder="2.000.000"
                                   class="input-professional">
                        </label>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2 flex items-end sm:items-end">
                <?php if(request()->hasAny(['q', 'type', 'city', 'max_price', 'available_only'])): ?>
                    <a href="<?php echo e(route('portal.index')); ?>" class="btn-ghost mt-4 sm:mt-6">
                        Atur ulang filter
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<section class="py-10">
    <div class="page-container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Daftar Rumah Kost</h2>
                <p class="section-subtitle">Menampilkan <?php echo e($kosts->total()); ?> properti</p>
            </div>
        </div>

        <?php if($kosts->isEmpty()): ?>
            <div class="card-professional p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-text-muted mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <h3 class="font-bold text-text-heading mb-2">Tidak ada kost yang cocok</h3>
                <p class="text-text-muted text-sm">Coba ubah filter pencarian Anda atau cari lokasi lain.</p>
                <a href="<?php echo e(route('portal.index')); ?>" class="btn-brand mt-4 inline-block text-sm">
                    Cari Lagi
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $__currentLoopData = $kosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('portal.show', $kost)); ?>" class="card-hover block">
                        <div class="relative aspect-[16/10] rounded-xl overflow-hidden border border-surface-200">
                            <img src="<?php echo e($kost->cover_url); ?>" alt="<?php echo e($kost->name); ?>"
                                 class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold text-white bg-black/60 backdrop-blur-sm">
                                    <span class="w-1.5 h-1.5 rounded-full <?php echo e($kost->available_rooms_count > 0 ? 'bg-emerald-400' : 'bg-slate-400'); ?>"></span>
                                    <?php echo e($kost->available_rooms_count); ?> Kamar
                                </span>
                            </div>
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($kost->typeBadgeClass()); ?>">
                                <?php echo e($kost->typeLabel()); ?>

                            </span>
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <div>
                                <p class="text-xs font-medium text-brand-600 mb-1 uppercase tracking-wider"><?php echo e($kost->city); ?></p>
                                <h3 class="font-bold text-lg text-text-heading mb-2"><?php echo e($kost->name); ?></h3>
                                <p class="text-xs text-text-muted line-clamp-2 mb-4"><?php echo e($kost->address); ?></p>
                            </div>

                            <div class="mt-auto pt-4 border-t border-surface-100 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] font-medium text-text-muted uppercase">Harga mulai dari</p>
                                    <p class="font-bold text-lg text-text-heading">
                                        <?php if($kost->min_price): ?>
                                            Rp <?php echo e(number_format($kost->min_price, 0, ',', '.')); ?><span class="text-xs font-normal text-text-muted">/bln</span>
                                        <?php else: ?>
                                            <span class="text-sm text-text-muted">Belum ada kamar</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600">
                                    Lihat Detail
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-10 flex justify-center">
                <?php echo e($kosts->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Map Section -->
<section class="bg-surface-50 py-10">
    <div class="page-container">
        <div class="card-professional p-6 md:p-8">
            <h2 class="section-title">Peta Lokasi</h2>
            <div class="aspect-video rounded-xl overflow-hidden border border-surface-200 soft-shadow">
                <iframe src="https://www.google.com/maps?q=The+Tjakra+Mulawarman+Semarang&output=embed" width="100%" height="100%" style="border:0;" loading="lazy" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views/portal/index.blade.php ENDPATH**/ ?>