<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        $availableRooms = \App\Models\Room::with(['images', 'kost'])
            ->where('status', 'tersedia')
            ->whereHas('kost', function ($q) {
                $q->where('is_active', true);
            })
            ->take(6)
            ->get();

        return view('auth.login', compact('availableRooms'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if (! $user->email_verified_at && $user->role !== 'admin') {
            return redirect()->route('verify.notice')->with('warning', 'Silakan verifikasi email Anda sebelum masuk ke sistem.');
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('portal.index'));
    }

    public function showRegister(): View
    {
        $availableRooms = \App\Models\Room::with(['images', 'kost'])
            ->where('status', 'tersedia')
            ->whereHas('kost', function ($q) {
                $q->where('is_active', true);
            })
            ->take(6)
            ->get();

        return view('auth.register', compact('availableRooms'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'terms' => ['required', 'accepted'],
        ]);

        $token = Str::random(60);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => 'user',
            'password' => Hash::make($validated['password']),
            'email_verification_token' => $token,
            'email_verification_token_expires_at' => now()->addHours(24),
        ]);

        Log::info('=== EMAIL VERIFICATION ===');
        Log::info('To: ' . $user->email);
        Log::info('Token: ' . $token);
        Log::info('Verify URL: ' . route('verify.email', ['token' => $token, 'email' => $user->email]));
        Log::info('===========================');

        return redirect()->route('verify.notice')->with('success', 'Akun berhasil dibuat. Silakan periksa email Anda untuk verifikasi sebelum masuk ke sistem.');
    }

    public function verifyNotice(): View
    {
        return view('auth.verify-notice');
    }

    public function verifyEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)
            ->where('email_verification_token', $request->token)
            ->where('email_verification_token_expires_at', '>', now())
            ->first();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Token verifikasi tidak valid atau sudah kedaluwarsa.');
        }

        $user->update([
            'email_verified_at' => now(),
            'email_verification_token' => null,
            'email_verification_token_expires_at' => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal.index')->with('success', 'Email berhasil diverifikasi! Selamat datang di The Tjakra Mulawarman.');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->whereNull('email_verified_at')->first();

        if ($user) {
            $token = Str::random(60);
            $user->update([
                'email_verification_token' => $token,
                'email_verification_token_expires_at' => now()->addHours(24),
            ]);

            Log::info('=== RESEND EMAIL VERIFICATION ===');
            Log::info('To: ' . $user->email);
            Log::info('Token: ' . $token);
            Log::info('Verify URL: ' . route('verify.email', ['token' => $token, 'email' => $user->email]));
            Log::info('==================================');

            return back()->with('success', 'Link verifikasi telah dikirim ulang ke email Anda.');
        }

        return back()->with('error', 'Email tidak ditemukan atau sudah diverifikasi.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.index')->with('success', 'Anda telah keluar dari sistem.');
    }
}
