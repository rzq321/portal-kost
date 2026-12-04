<?php

use App\Http\Controllers\Admin\BookingVerificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\KostController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\User\BookingController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. PORTAL PUBLIK (Bisa diakses tanpa login)
// ==========================================
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/kost/{kost}', [PortalController::class, 'show'])->name('portal.show');
Route::get('/kost/{kost}/room/{room}', [PortalController::class, 'roomShow'])->name('portal.room.show');
Route::get('/sitemap.xml', [PortalController::class, 'sitemap'])->name('sitemap');

// ==========================================
// 2. AUTENTIKASI (Login, Register, Logout)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Email Verification
Route::middleware('guest')->group(function () {
    Route::get('/verify/notice', [AuthController::class, 'verifyNotice'])->name('verify.notice');
    Route::get('/verify/email', [AuthController::class, 'verifyEmail'])->name('verify.email');
    Route::post('/verify/resend', [AuthController::class, 'resendVerification'])->name('verify.resend');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// 3. AREA PENYEWA / USER (Wajib Login)
// ==========================================
Route::middleware('auth')->prefix('booking')->name('user.bookings.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/room/{room}/create', [BookingController::class, 'create'])->name('create');
    Route::post('/room/{room}', [BookingController::class, 'store'])->name('store');
    Route::get('/{booking}', [BookingController::class, 'show'])->name('show');
    Route::post('/{booking}/payment', [BookingController::class, 'uploadPayment'])->name('upload-payment');
    Route::post('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');
});

// ==========================================
// 4. AREA ADMIN PENGELOLA KOST (Wajib Role Admin)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('export/bookings', [DashboardController::class, 'exportBookings'])->name('export.bookings');
    Route::get('export/bookings/xlsx', [DashboardController::class, 'exportBookingsXlsx'])->name('export.bookings.xlsx');
    Route::get('export/bookings/pdf', [DashboardController::class, 'exportBookingsPdf'])->name('export.bookings.pdf');

    // Manajemen Pengguna (Penyewa)
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);

    // Manajemen Rumah Kost & Foto Kost
    Route::resource('kosts', KostController::class)->except(['show']);
    Route::post('kosts/{kost}/images/{image}/cover', [KostController::class, 'setCoverImage'])
        ->name('kosts.images.cover');
    Route::delete('kosts/{kost}/images/{image}', [KostController::class, 'destroyImage'])
        ->name('kosts.images.destroy');

    // Manajemen Kamar & Foto Detail Kamar
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::delete('rooms/{room}/images/{image}', [RoomController::class, 'destroyImage'])
        ->name('rooms.images.destroy');

    // Verifikasi Pembayaran & Manajemen Penghuni
    Route::get('bookings', [BookingVerificationController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingVerificationController::class, 'show'])->name('bookings.show');
    Route::post('payments/{payment}/approve', [BookingVerificationController::class, 'approvePayment'])
        ->name('payments.approve');
    Route::post('payments/{payment}/reject', [BookingVerificationController::class, 'rejectPayment'])
        ->name('payments.reject');
    Route::post('bookings/{booking}/checkout', [BookingVerificationController::class, 'checkout'])
        ->name('bookings.checkout');
    Route::post('bookings/{booking}/cancel', [BookingVerificationController::class, 'cancel'])
        ->name('bookings.cancel');
    Route::resource('expenses', ExpenseController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
});
