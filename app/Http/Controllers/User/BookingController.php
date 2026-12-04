<?php

namespace App\Http\Controllers\User;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::query()
            ->where('user_id', Auth::id())
            ->with(['room.kost', 'room.images', 'latestPayment'])
            ->latest('id')
            ->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }

    public function create(Room $room): View|RedirectResponse
    {
        $room->load(['kost', 'images']);

        if (! $room->isAvailable() || ! $room->kost->is_active) {
            return redirect()
                ->route('portal.show', $room->kost)
                ->with('error', 'Maaf, kamar ini sedang tidak tersedia untuk dipesan.');
        }

        return view('user.bookings.create', compact('room'));
    }

    public function store(Request $request, Room $room): RedirectResponse
    {
        if (! $room->isAvailable() || ! $room->kost->is_active) {
            return redirect()
                ->route('portal.show', $room->kost)
                ->with('error', 'Maaf, kamar ini sudah tidak tersedia.');
        }

        $validated = $request->validate([
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:24'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'check_in_date.after_or_equal' => 'Tanggal masuk minimal hari ini.',
        ]);

        $existingPending = Booking::query()
            ->where('user_id', Auth::id())
            ->where('room_id', $room->id)
            ->whereIn('status', ['pending_payment', 'waiting_verification'])
            ->first();

        if ($existingPending) {
            return redirect()
                ->route('user.bookings.show', $existingPending)
                ->with('success', 'Anda sudah memiliki pengajuan booking aktif untuk kamar ini. Silakan selesaikan pembayarannya.');
        }

        $duration = (int) $validated['duration_months'];
        $totalPrice = $room->price_per_month * $duration;

        $bookingCode = 'BK-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        while (Booking::where('booking_code', $bookingCode)->exists()) {
            $bookingCode = 'BK-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        }

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in_date' => $validated['check_in_date'],
            'duration_months' => $duration,
            'total_price' => $totalPrice,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending_payment',
        ]);

        return redirect()
            ->route('user.bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat! Silakan transfer sesuai instruksi dan unggah bukti pembayaran.');
    }

    public function show(Booking $booking): View
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        $booking->load(['room.kost', 'room.images', 'payments']);

        return view('user.bookings.show', compact('booking'));
    }

    public function uploadPayment(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        if (! in_array($booking->status, ['pending_payment', 'rejected', 'active'], true)) {
            return back()->with('error', 'Status booking ini tidak memerlukan unggah bukti pembayaran.');
        }

        $validated = $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_bank' => ['required', 'string', 'max:80'],
            'transfer_date' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'proof_image.required' => 'Silakan pilih gambar bukti pembayaran.',
            'proof_image.image' => 'File bukti pembayaran harus berupa gambar.',
            'proof_image.mimes' => 'Format gambar yang didukung hanya JPG, JPEG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran gambar bukti pembayaran maksimal 2 MB.',
        ]);

        $isMonthlyRenewal = $booking->status === 'active';
        $proofPath = ImageHelper::upload($request->file('proof_image'), 'payments');

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $isMonthlyRenewal ? $booking->room->price_per_month : $booking->total_price,
            'payment_type' => $isMonthlyRenewal ? 'monthly' : 'initial',
            'proof_image_path' => $proofPath,
            'sender_name' => $validated['sender_name'],
            'sender_bank' => $validated['sender_bank'],
            'transfer_date' => $validated['transfer_date'],
            'status' => 'pending',
        ]);

        if (! $isMonthlyRenewal) {
            $booking->update(['status' => 'waiting_verification']);
        }

        return redirect()
            ->route('user.bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi admin.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        if (! in_array($booking->status, ['pending_payment', 'rejected'], true)) {
            return back()->with('error', 'Booking yang sedang diverifikasi atau sudah aktif tidak dapat dibatalkan sendiri.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('user.bookings.index')
            ->with('success', 'Pengajuan booking berhasil dibatalkan.');
    }
}
