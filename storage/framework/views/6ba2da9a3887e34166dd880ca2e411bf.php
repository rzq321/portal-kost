<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO: Primary title -->
    <title><?php echo $__env->yieldContent('title', 'The Tjakra Mulawarman - Portal Booking Rumah Kost Nyaman'); ?></title>

    <!-- SEO: Meta description -->
    <meta name="description" content="<?php echo $__env->yieldContent('metaDescription', 'Tempat kost nyaman dan strategis di Semarang. Fasilitas lengkap, harga terjangkau, dan booking online mudah. Cari kamar kost Anda sekarang!'); ?>">

    <!-- SEO: Meta keywords -->
    <meta name="keywords" content="<?php echo $__env->yieldContent('metaKeywords', 'kost, kost murah, kost semarang, kost putra, kost putri, kost campur, sewa kamar, booking kost, properti kos'); ?>">

    <!-- SEO: Robots -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

    <!-- SEO: Canonical URL -->
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonicalUrl', url()->current()); ?>">

    <!-- SEO: Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="The Tjakra Mulawarman">
    <meta property="og:title" content="<?php echo $__env->yieldContent('ogTitle', 'The Tjakra Mulawarman'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('ogDescription', ''); ?>">
    <meta property="og:url" content="<?php echo $__env->yieldContent('ogUrl', url()->current()); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('ogImage', asset('images/og-default.jpg')); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('twitterTitle', 'The Tjakra Mulawarman'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('twitterDescription', ''); ?>">
    <meta name="twitter:image" content="<?php echo $__env->yieldContent('twitterImage', asset('images/og-default.jpg')); ?>">

    <!-- Structured Data: Organization -->
    <?php echo $__env->yieldContent('jsonLdOrganization', ''); ?>
    <!-- Structured Data: LocalBusiness / Lodging -->
    <?php echo $__env->yieldContent('jsonLdBusiness', ''); ?>
    <!-- Structured Data: WebSite -->
    <?php echo $__env->yieldContent('jsonLdWebsite', ''); ?>
    <!-- Structured Data: BreadcrumbList -->
    <?php echo $__env->yieldContent('jsonLdBreadcrumbs', ''); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .brand-bg { background-color: #3730a3; }
        .brand-bg-hover:hover { background-color: #312e81; }
        .text-brand { color: #3730a3; }
        .hover-text-brand:hover { color: #3730a3; }
        .bg-brand-light { background-color: #eff6ff; }
        .border-brand { border-color: #3730a3; }
    </style>
</head>
<body class="bg-surface-50 text-text-body min-h-screen flex flex-col antialiased">
    <header class="bg-white border-b border-surface-200 sticky top-0 z-20 soft-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="<?php echo e(route('portal.index')); ?>" class="flex items-center gap-2 font-bold text-xl text-brand tracking-tight">
                <span class="text-brand">The Tjakra</span>
                <span class="text-text-muted">Mulawarman</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-text-muted">
                <a href="<?php echo e(route('portal.index')); ?>" class="hover-text-brand transition-colors">Cari Kost</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-3 py-1.5 rounded-lg bg-brand-50 text-brand-700 font-medium hover:bg-brand-100 transition-colors">
                            Panel Admin
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('user.bookings.index')); ?>" class="hover-text-brand transition-colors">
                            Booking Saya
                        </a>
                    <?php endif; ?>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-text-muted hover:text-rose-600 transition-colors">Keluar (<?php echo e(auth()->user()->name); ?>)</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="hover-text-brand transition-colors">Masuk</a>
                    <a href="<?php echo e(route('register')); ?>" class="px-4 py-1.5 rounded-lg brand-bg text-white font-semibold hover:bg-brand-700 transition-colors">
                        Daftar
                    </a>
                <?php endif; ?>
            </nav>

            <div class="md:hidden flex items-center gap-2">
                <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="text-text-body">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-b border-surface-200 soft-shadow">
            <div class="px-4 py-3 space-y-2">
                <a href="<?php echo e(route('portal.index')); ?>" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-brand transition-colors">Cari Kost</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-brand-700 bg-brand-50 hover:bg-brand-100 transition-colors">Panel Admin</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('user.bookings.index')); ?>" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-brand transition-colors">Booking Saya</a>
                    <?php endif; ?>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline w-full">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-rose-600 transition-colors">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-brand transition-colors">Masuk</a>
                    <a href="<?php echo e(route('register')); ?>" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 transition-colors">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-1">
        <?php if(session('success')): ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium flex items-center gap-2 soft-shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <?php echo e(session('success')); ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-lg bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium flex items-center gap-2 soft-shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <?php echo e(session('error')); ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-lg bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium soft-shadow">
                    <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->yieldPushContent('whatsapp_fab'); ?>

    <!-- JSON-LD Structured Data -->
    <?php echo $__env->yieldContent('jsonLdOrganization'); ?>
    <?php echo $__env->yieldContent('jsonLdWebsite'); ?>
    <?php echo $__env->yieldContent('jsonLdBusiness'); ?>
    <?php echo $__env->yieldContent('jsonLdBreadcrumbs'); ?>

    <script>
        function openLightbox(src, caption) {
            const overlay = document.createElement('div');
            overlay.style.position = 'fixed';
            overlay.style.inset = '0';
            overlay.style.zIndex = '1000';
            overlay.style.background = 'rgba(0,0,0,0.9)';
            overlay.style.display = 'flex';
            overlay.style.flexDirection = 'column';
            overlay.style.alignItems = 'center';
            overlay.style.justifyContent = 'center';
            overlay.style.padding = '1rem';
            overlay.style.cursor = 'zoom-out';

            const img = document.createElement('img');
            img.src = src;
            img.style.maxWidth = '90vw';
            img.style.maxHeight = '75vh';
            img.style.objectFit = 'contain';
            img.style.borderRadius = '0.5rem';
            img.style.boxShadow = '0 0 20px rgba(0,0,0,0.5)';

            const cap = document.createElement('div');
            cap.textContent = caption || '';
            cap.style.color = '#fff';
            cap.style.marginTop = '0.75rem';
            cap.style.fontSize = '0.875rem';
            cap.style.textAlign = 'center';

            overlay.appendChild(img);
            overlay.appendChild(cap);
            overlay.onclick = () => document.body.removeChild(overlay);
            document.body.appendChild(overlay);
        }
    </script>

    <footer class="bg-white border-t border-surface-200 mt-auto soft-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-xs text-text-muted">
            &copy; <?php echo e(date('Y')); ?> The Tjakra Mulawarman. All rights reserved.
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\layouts\app.blade.php ENDPATH**/ ?>