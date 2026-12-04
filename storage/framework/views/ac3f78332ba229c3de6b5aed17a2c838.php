<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin The Tjakra Mulawarman'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .text-brand { color: #3730a3; }
        .hover-text-brand:hover { color: #3730a3; }
        .bg-brand-light { background-color: #eff6ff; }
        .border-brand { border-color: #3730a3; }
    </style>
</head>
<body class="bg-surface-50 text-text-body min-h-screen flex flex-col lg:flex-row antialiased">
    <!-- Top bar mobile (hanya tampil < lg) -->
    <header class="lg:hidden sticky top-0 z-30 bg-white border-b border-surface-200 soft-shadow">
        <div class="h-14 px-3 flex items-center justify-between gap-2">
            <button id="sidebarToggle" type="button" aria-label="Buka menu" aria-expanded="false"
                    class="btn-icon -ml-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-1.5 font-bold text-base tracking-tight">
                <span class="text-brand">The Tjakra</span><span class="text-text-muted">Admin</span>
            </a>
            <a href="<?php echo e(route('portal.index')); ?>" class="btn-icon" aria-label="Lihat Portal">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Backdrop drawer -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden"></div>

    <aside id="adminSidebar" class="fixed top-0 left-0 z-40 h-screen w-72 max-w-[80%] bg-white text-text-body flex-shrink-0 border-r border-surface-200 soft-shadow flex flex-col -translate-x-full transition-transform duration-300 lg:sticky lg:top-0 lg:translate-x-0 lg:max-w-none">
        <div class="p-5 border-b border-surface-200 flex-shrink-0">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="font-bold text-lg text-text-heading flex items-center gap-2 tracking-tight">
                <span class="text-brand">The Tjakra</span>
                <span class="text-text-muted">Admin</span>
            </a>
            <a href="<?php echo e(route('portal.index')); ?>" class="mt-4 inline-flex items-center gap-2 text-xs text-brand-600 hover:bg-brand-50 px-2.5 py-1.5 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Lihat Portal
            </a>
        </div>

        <nav class="p-4 space-y-1 text-sm flex-1 overflow-y-auto">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="admin-nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-brand-50 text-brand-700 font-medium' : ''); ?> flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                </svg>
                Dashboard
            </a>
            <a href="<?php echo e(route('admin.kosts.index')); ?>"
               class="admin-nav-link <?php echo e(request()->routeIs('admin.kosts.*') ? 'bg-brand-50 text-brand-700 font-medium' : ''); ?> flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                </svg>
                Rumah Kost & Foto
            </a>
            <a href="<?php echo e(route('admin.rooms.index')); ?>"
               class="admin-nav-link <?php echo e(request()->routeIs('admin.rooms.*') ? 'bg-brand-50 text-brand-700 font-medium' : ''); ?> flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                </svg>
                Kamar & Foto Detail
            </a>
            <a href="<?php echo e(route('admin.expenses.index')); ?>"
               class="admin-nav-link <?php echo e(request()->routeIs('admin.expenses.*') ? 'bg-brand-50 text-brand-700 font-medium' : ''); ?> flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6.75A2.25 2.25 0 016 4.5h12a2.25 2.25 0 012.25 2.25v10.5A2.25 2.25 0 0118 19.5H6a2.25 2.25 0 01-2.25-2.25V6.75z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 11.25h3.75" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 11.25a.75.75 0 100 1.5.75.75 0 000-1.5z" />
                </svg>
                Pengeluaran Bisnis
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="admin-nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'bg-brand-50 text-brand-700 font-medium' : ''); ?> flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Kelola Pengguna
            </a>
            <a href="<?php echo e(route('admin.bookings.index')); ?>"
               class="admin-nav-link <?php echo e(request()->routeIs('admin.bookings.*') ? 'bg-brand-50 text-brand-700 font-medium' : ''); ?> flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z" />
                </svg>
                Booking & Verifikasi
            </a>
        </nav>

        <div class="mt-auto p-4 border-t border-surface-200 flex-shrink-0 text-xs text-text-muted">
            <p class="mb-3 truncate font-medium text-text-heading">Login: <?php echo e(auth()->user()->name); ?></p>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-none w-full">
        <?php if(session('success')): ?>
            <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium flex items-center gap-2 soft-shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium flex items-center gap-2 soft-shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium soft-shadow">
                <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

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

    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!sidebar || !toggle || !backdrop) return;

            function open() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            }
            function close() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            }
            toggle.addEventListener('click', function () {
                sidebar.classList.contains('-translate-x-full') ? open() : close();
            });
            backdrop.addEventListener('click', close);
            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 1024) close();
                });
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') close();
            });
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\layouts\admin.blade.php ENDPATH**/ ?>