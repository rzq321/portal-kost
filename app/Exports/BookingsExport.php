<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Booking::with(['user', 'room.kost'])->latest('id')->get()->map(function ($b) {
            return [
                $b->booking_code,
                $b->user?->name,
                $b->room?->kost?->name,
                $b->room?->room_number,
                $b->status,
                $b->total_price,
                $b->check_in_date,
            ];
        });
    }

    public function headings(): array
    {
        return ['Kode Booking', 'Penyewa', 'Kost', 'Kamar', 'Status', 'Total', 'Check-in'];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 18,
            'B' => 22,
            'C' => 26,
            'D' => 10,
            'E' => 14,
            'F' => 14,
            'G' => 14,
        ];
    }
}
