<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BookingsExport;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Expense;
use App\Models\Kost;
use App\Models\Payment;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_kosts' => Kost::count(),
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'tersedia')->count(),
            'occupied_rooms' => Room::where('status', 'terisi')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'active_tenants' => Booking::where('status', 'active')->count(),
            'overdue_tenants' => Booking::where('status', 'active')
                ->where('next_due_date', '<', now()->toDateString())
                ->count(),
            'monthly_income' => Payment::where('status', 'verified')
                ->whereMonth('verified_at', now()->month)
                ->whereYear('verified_at', now()->year)
                ->sum('amount'),
            'monthly_expense' => Expense::whereMonth('expense_date', now()->month)
                ->whereYear('expense_date', now()->year)
                ->sum('amount'),
        ];

        $pendingPayments = Payment::query()
            ->where('status', 'pending')
            ->with(['booking.user', 'booking.room.kost'])
            ->latest('id')
            ->take(8)
            ->get();

        $overdueBookings = Booking::query()
            ->where('status', 'active')
            ->where('next_due_date', '<', now()->toDateString())
            ->with(['user', 'room.kost'])
            ->latest('next_due_date')
            ->take(8)
            ->get();

        $monthlyIncome = [];
        $monthlyExpense = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyIncome[] = [
                'label' => $date->format('M Y'),
                'value' => (float) Payment::where('status', 'verified')
                    ->whereMonth('verified_at', $date->month)
                    ->whereYear('verified_at', $date->year)
                    ->sum('amount'),
            ];
            $monthlyExpense[] = (float) Expense::whereMonth('expense_date', $date->month)
                ->whereYear('expense_date', $date->year)
                ->sum('amount');
        }

        $expenseByCategory = Expense::selectRaw('category, sum(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingPayments', 'monthlyIncome', 'monthlyExpense', 'overdueBookings', 'expenseByCategory'));
    }

    public function exportBookings(Request $request)
    {
        $bookings = Booking::with(['user', 'room.kost'])->latest('id')->get();
        $filename = 'bookings-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($bookings) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Booking', 'Penyewa', 'Kost', 'Kamar', 'Status', 'Total', 'Check-in']);
            foreach ($bookings as $b) {
                fputcsv($handle, [
                    $b->booking_code,
                    $b->user?->name,
                    $b->room?->kost?->name,
                    $b->room?->room_number,
                    $b->status,
                    $b->total_price,
                    $b->check_in_date,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportBookingsXlsx()
    {
        return Excel::download(new BookingsExport, 'bookings-'.now()->format('Ymd-His').'.xlsx');
    }

    public function exportBookingsPdf()
    {
        $bookings = Booking::with(['user', 'room.kost'])->latest('id')->get();
        $pdf = Pdf::loadView('admin.exports.bookings', compact('bookings'));
        return $pdf->download('bookings-'.now()->format('Ymd-His').'.pdf');
    }
}
