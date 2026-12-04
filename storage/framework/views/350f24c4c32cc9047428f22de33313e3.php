<?php $__env->startSection('title', 'Daftar Akun - The Tjakra Mulawarman'); ?>

<?php $__env->startSection('metaDescription', 'Daftar akun penyewa di The Tjakra Mulawarman untuk memesan kamar kost dan mengunggah bukti pembayaran dengan mudah dan aman.'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex flex-col">
    <!-- Auth Header -->
    <header class="bg-white border-b border-surface-200 sticky top-0 z-20 soft-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="<?php echo e(route('portal.index')); ?>" class="text-sm font-medium text-text-muted hover:text-brand-600 transition-colors">
                ← Kembali ke Beranda
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center bg-surface-50 px-4 py-8">
        <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-0">
            <!-- Left: Register Form -->
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:p-12 min-h-[600px]">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-text-heading mb-2">Daftar Sekarang</h1>
                    <p class="text-text-muted text-sm">Isi data Anda untuk mulai mencari dan memesan kamar kost.</p>
                </div>

                <form action="<?php echo e(route('register')); ?>" method="POST" class="space-y-5">
                    <?php echo csrf_field(); ?>

                    <div class="form-field">
                        <label class="form-label">
                            Nama Lengkap
                            <span class="form-required">*</span>
                        </label>
                        <input type="text" name="name" value="<?php echo e(old('name')); ?>" required
                               autocomplete="name"
                               class="input-professional <?php echo e($errors->has('name') ? 'input-error' : ''); ?>

                               <?php echo e($errors->has('name') ? 'ring-1 ring-danger-500' : ''); ?>"
                               placeholder="Contoh: Budi Santoso">
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-field">
                        <label class="form-label">
                            Email
                            <span class="form-required">*</span>
                        </label>
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                               autocomplete="email"
                               class="input-professional <?php echo e($errors->has('email') ? 'input-error' : ''); ?>

                               <?php echo e($errors->has('email') ? 'ring-1 ring-danger-500' : ''); ?>"
                               placeholder="nama@email.com">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p class="text-[10px] text-text-muted mt-1">Email akan digunakan untuk verifikasi akun Anda.</p>
                    </div>

                    <div class="form-field">
                        <label class="form-label">
                            Nomor WhatsApp / HP
                            <span class="form-required">*</span>
                        </label>
                        <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="0812xxxxxxxx" required
                               autocomplete="tel"
                               class="input-professional <?php echo e($errors->has('phone') ? 'input-error' : ''); ?>

                               <?php echo e($errors->has('phone') ? 'ring-1 ring-danger-500' : ''); ?>">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-field relative">
                        <label class="form-label">
                            Password
                            <span class="form-required">*</span>
                        </label>
                        <input type="password" id="registerPassword" name="password" required
                               autocomplete="new-password"
                               class="input-professional pr-16 <?php echo e($errors->has('password') ? 'input-error' : ''); ?>

                               <?php echo e($errors->has('password') ? 'ring-1 ring-danger-500' : ''); ?>"
                               placeholder="••••••••">
                        <button type="button" id="toggleRegisterPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-muted hover:text-brand-600 transition-colors" aria-label="Tampilkan password">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7m-11.084 3c1.272 3.057 5.063 5 9.542 5 4.478 0 8.268-2.943 9.542-5m-6.486 3c-1.133-1.395-2.73-1.947-4.038-1.947S3.774 14.293 2.641 15.84c-.582.94-.692 2.12-.327 3.24m13.241-6.24c.376-.607.564-1.35.564-2.167 0-1.666-.6-3.17-1.581-4.134" />
                            </svg>
                        </button>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-field relative">
                        <label class="form-label">
                            Konfirmasi Password
                            <span class="form-required">*</span>
                        </label>
                        <input type="password" id="registerConfirmPassword" name="password_confirmation" required
                               autocomplete="new-password"
                               class="input-professional pr-16 <?php echo e($errors->has('password_confirmation') ? 'input-error' : ''); ?>

                               <?php echo e($errors->has('password_confirmation') ? 'ring-1 ring-danger-500' : ''); ?>"
                               placeholder="••••••••">
                        <button type="button" id="toggleRegisterConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-muted hover:text-brand-600 transition-colors" aria-label="Tampilkan password">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7m-11.084 3c1.272 3.057 5.063 5 9.542 5 4.478 0 8.268-2.943 9.542-5m-6.486 3c-1.133-1.395-2.73-1.947-4.038-1.947S3.774 14.293 2.641 15.84c-.582.94-.692 2.12-.327 3.24m13.241-6.24c.376-.607.564-1.35.564-2.167 0-1.666-.6-3.17-1.581-4.134" />
                            </svg>
                        </button>
                        <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-field mb-0 flex items-center gap-2">
                        <input type="checkbox" name="terms" id="terms" required class="form-checkbox">
                        <label for="terms" class="text-xs text-text-muted">
                            Saya setuju dengan <a href="#" class="text-brand-600 font-medium hover:text-brand-700">syarat dan ketentuan</a> serta kebijakan privasi.
                        </label>
                        <?php $__errorArgs = ['terms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error mt-1">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-brand w-full form-actions-primary py-3 text-base">
                            Daftar Akun
                        </button>
                    </div>
                </form>

                <div class="relative mt-10">
                    <div class="absolute inset-0 flex items-center">
                        <span class="w-full border-t border-surface-200"></span>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="px-4 bg-white text-text-muted">atau lanjutkan dengan</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 mt-4">
                    <button type="button" class="btn-ghost w-full text-sm flex items-center justify-center gap-2 border border-surface-200 hover:border-brand-300 transition-colors py-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.75 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.62-.35-1.3-.35-2.09s.13-1.47.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12c0 1.78.43 3.45 1.18 4.93l3.66-2.84z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07h3.66c.89-1.46 2.3-2.47 3.94-2.84z"/>
                        </svg>
                        Daftar dengan Google
                    </button>
                </div>

                <p class="text-center text-xs text-text-muted mt-8">
                    Sudah punya akun?
                    <a href="<?php echo e(route('login')); ?>" class="text-brand-600 font-medium hover:text-brand-700 transition-colors">Masuk di sini</a>
                </p>
            </div>

            <!-- Right: Available Rooms Carousel -->
            <div class="hidden lg:flex flex-col justify-center p-6 sm:p-8 lg:p-12 min-h-[600px] bg-white rounded-2xl border border-surface-200 soft-shadow overflow-hidden">
                <div class="text-center mb-6">
                    <h2 class="text-xl font-bold text-text-heading mb-2">Kamar Tersedia</h2>
                    <p class="text-text-muted text-sm">Pilih kamar kost nyaman untuk Anda</p>
                </div>

                <!-- Carousel -->
                <div class="relative flex-1 overflow-hidden">
                    <div id="roomCarousel" class="transition-all duration-500 ease-in-out h-[300px] flex">
                        <?php $__empty_1 = true; $__currentLoopData = $availableRooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="room-slide flex flex-col p-4 bg-surface-50 rounded-xl border border-surface-100 min-w-full">
                                <div class="h-24 rounded-lg overflow-hidden mb-3 bg-white border border-surface-200">
                                    <?php if($room->images->isNotEmpty()): ?>
                                        <img src="<?php echo e($room->images->first()->url); ?>" alt="<?php echo e($room->room_number); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full bg-surface-100 flex items-center justify-center">
                                            <svg class="h-8 w-8 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L8 14m-2-4l4.586-4.586a2 2 0 012.828 0L8 10M4 16l4.586-4.586a2 2 0 012.828 0L8 14m-2-4l4.586-4.586a2 2 0 012.828 0L8 10m-4 4l4.586-4.586a2 2 0 012.828 0L8 14" />
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold text-emerald-700 bg-emerald-50 mb-1 block">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Tersedia
                                    </span>
                                    <h3 class="font-bold text-text-heading text-sm mb-1"><?php echo e($room->kost->name ?? 'Kost'); ?> - Kamar <?php echo e($room->room_number); ?></h3>
                                    <p class="text-text-muted text-xs"><?php echo e($room->kost->city ?? '-'); ?>, <?php echo e($room->kost->address ?? '-'); ?></p>
                                    <p class="font-bold text-brand-700 text-sm mt-1">Rp <?php echo e(number_format($room->price_per_month, 0, ',', '.')); ?> / bln</p>
                                    <?php if($room->size): ?>
                                        <p class="text-[10px] text-text-muted mt-1">Ukuran: <?php echo e($room->size); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="flex flex-col items-center justify-center h-full text-center">
                                <svg class="h-12 w-12 text-text-muted mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-4m3 4v-4m3 4v-4m3 4v-4m-13 8m-1-8m6 0V10m1 4v4m1-4v2m6-4v2m6-4v2m3-3v10h-8" />
                                </svg>
                                <p class="text-text-muted text-sm">Belum ada kamar tersedia saat ini</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if($availableRooms->count() > 1): ?>
                        <div class="flex justify-center gap-2 mt-4">
                            <?php for($i = 0; $i < $availableRooms->count(); $i++): ?>
                                <button onclick="goToSlide(<?php echo e($i); ?>)" class="slide-dot <?php echo e($i === 0 ? 'bg-brand-600 w-3' : 'bg-surface-200 w-2'); ?> h-2 rounded-full transition-colors" aria-label="Slide <?php echo e($i + 1); ?>"></button>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-6 text-center">
                    <a href="<?php echo e(route('portal.index')); ?>" class="text-xs font-medium text-brand-600 hover:text-brand-700">
                        Lihat semua kamar tersedia →
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.room-slide');
    const totalSlides = slides.length;
    const carousel = document.getElementById('roomCarousel');

    function updateSlide() {
        if (totalSlides === 0) return;
        carousel.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
        document.querySelectorAll('.slide-dot').forEach((dot, idx) => {
            dot.className = 'slide-dot ' + (idx === currentSlide ? 'bg-brand-600 w-3' : 'bg-surface-200 w-2') + ' h-2 rounded-full transition-colors';
        });
    }

    function goToSlide(index) {
        currentSlide = index;
        updateSlide();
        resetTimer();
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlide();
    }

    let timer = setInterval(nextSlide, 5000);

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(nextSlide, 5000);
    }

    // Password eye toggle - Register
    document.getElementById('toggleRegisterPassword')?.addEventListener('click', function () {
        const input = document.getElementById('registerPassword');
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        this.innerHTML = isPassword
            ? '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12c0-1.65-2.7-3-6-3s-6 1.35-6 3m6 0c0 1.65 2.7 3 6 3s6-1.35 6-3" /></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12h20" /></svg>';
    });

    document.getElementById('toggleRegisterConfirmPassword')?.addEventListener('click', function () {
        const input = document.getElementById('registerConfirmPassword');
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        this.innerHTML = isPassword
            ? '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12c0-1.65-2.7-3-6-3s-6 1.35-6 3m6 0c0 1.65 2.7 3 6 3s6-1.35 6-3" /></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12h20" /></svg>';
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views/auth/register.blade.php ENDPATH**/ ?>