<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::query()
            ->with(['user', 'room.kost', 'latestPayment'])
            ->latest('id');

        if ($status = $request->input('status')) {
            if ($status === 'has_pending_payment') {
                $query->whereHas('payments', fn ($q) => $q->where('status', 'pending'));
            } else {
                $query->where('status', $status);
            }
        }

        $bookings = $query->paginate(12)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'room.kost', 'payments.verifier']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approvePayment(Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'verified',
                'rejection_reason' => null,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            $booking = $payment->booking()->with('room')->firstOrFail();

            if ($payment->payment_type === 'initial') {
                $booking->update([
                    'status' => 'active',
                    'next_due_date' => $booking->check_in_date->copy()->addMonths($booking->duration_months),
                ]);

                $booking->room->update(['status' => 'terisi']);
            } else {
                $baseDate = $booking->next_due_date ?? now();
                $booking->update([
                    'status' => 'active',
                    'next_due_date' => $baseDate->copy()->addMonth(),
                ]);
            }
        });

        return back()->with('success', 'Pembayaran berhasil diverifikasi! Status kamar dan masa sewa telah diperbarui.');
    }

    public function rejectPayment(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Mohon isi alasan penolakan agar penyewa dapat memperbaikinya.',
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            if ($payment->payment_type === 'initial') {
                $payment->booking()->update(['status' => 'rejected']);
            }
        });

        return back()->with('success', 'Pembayaran ditolak dengan alasan tercatat. Penyewa dapat mengunggah ulang bukti bayar.');
    }

    public function checkout(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'active') {
            return back()->with('error', 'Hanya penghuni berstatus Aktif yang dapat di-checkout.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'completed']);
            $booking->room->update(['status' => 'tersedia']);
        });

        return back()->with('success', 'Penghuni berhasil check-out. Status kamar kembali Tersedia.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        if (! in_array($booking->status, ['pending_payment', 'waiting_verification', 'rejected'], true)) {
            return back()->with('error', 'Booking yang sudah aktif atau selesai tidak dapat dibatalkan oleh admin.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking berhasil dibatalkan oleh admin.');
    }
}
