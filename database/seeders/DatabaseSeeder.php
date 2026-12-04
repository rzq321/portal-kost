<?php

namespace Database\Seeders;

use App\Models\Kost;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Demo
        User::updateOrCreate(
            ['email' => 'admin@kostku.test'],
            [
                'name' => 'Admin Pengelola Kost',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Akun User / Pencari Kost Demo
        User::updateOrCreate(
            ['email' => 'penyewa@kostku.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081298765432',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ]
        );

        // Data Rumah Kost Demo 1
        $kost1 = Kost::updateOrCreate(
            ['slug' => 'the-tjakra-mulawarman-semarang'],
            [
                'name' => 'The Tjakra Mulawarman',
                'type' => 'putri',
                'city' => 'Semarang',
                'address' => 'Jl. Mulawarman, Semarang, Jawa Tengah',
                'description' => 'Kost putri bersih, tenang, dan strategis di Kota Semarang.',
                'rules' => "1. Jam malam tamu maksimal pukul 21.00 WIB.\n2. Dilarang merokok di dalam kamar.\n3. Menjaga kebersihan area dapur dan ruang bersama.",
                'facilities' => ['WiFi Kencang', 'Dapur Bersama', 'Parkir Motor', 'CCTV 24 Jam', 'Mesin Cuci'],
                'bank_name' => 'BCA',
                'bank_account_number' => '8820192837',
                'bank_account_holder' => 'PT Harmoni Properti',
                'whatsapp_number' => '081770609164',
                'is_active' => true,
            ]
        );

        $rooms1 = [
            ['room_number' => 'A1', 'room_type' => 'Standard AC', 'price_per_month' => 1650000, 'size' => '3x3.5 m', 'facilities' => ['AC', 'Kasur Springbed', 'Lemari', 'Meja Belajar', 'Kamar Mandi Dalam'], 'status' => 'tersedia'],
            ['room_number' => 'A2', 'room_type' => 'Standard AC', 'price_per_month' => 1650000, 'size' => '3x3.5 m', 'facilities' => ['AC', 'Kasur Springbed', 'Lemari', 'Meja Belajar', 'Kamar Mandi Dalam'], 'status' => 'tersedia'],
            ['room_number' => 'B1', 'room_type' => 'Deluxe Balkon', 'price_per_month' => 2100000, 'size' => '4x4 m', 'facilities' => ['AC', 'TV', 'Water Heater', 'Kulkas Mini', 'Balkon Pribadi', 'Kamar Mandi Dalam'], 'status' => 'terisi'],
            ['room_number' => 'B2', 'room_type' => 'Deluxe Balkon', 'price_per_month' => 2100000, 'size' => '4x4 m', 'facilities' => ['AC', 'TV', 'Water Heater', 'Kulkas Mini', 'Balkon Pribadi', 'Kamar Mandi Dalam'], 'status' => 'tersedia'],
            ['room_number' => 'C1', 'room_type' => 'VIP Suite', 'price_per_month' => 2750000, 'size' => '4.5x5 m', 'facilities' => ['AC', 'Smart TV', 'Water Heater', 'Kulkas', 'Sofa', 'Balkon Pribadi', 'Kamar Mandi Dalam'], 'status' => 'tersedia'],
            ['room_number' => 'C2', 'room_type' => 'VIP Suite', 'price_per_month' => 2750000, 'size' => '4.5x5 m', 'facilities' => ['AC', 'Smart TV', 'Water Heater', 'Kulkas', 'Sofa', 'Balkon Pribadi', 'Kamar Mandi Dalam'], 'status' => 'tersedia'],
        ];

        foreach ($rooms1 as $roomData) {
            Room::updateOrCreate(
                ['kost_id' => $kost1->id, 'room_number' => $roomData['room_number']],
                $roomData + ['description' => 'Kamar nyaman dengan pencahayaan alami dan ventilasi udara yang baik.']
            );
        }

        // Kost Putra Semarang
        $kostPutra = Kost::updateOrCreate(
            ['slug' => 'the-tjakra-mulawarman-putra-semarang'],
            [
                'name' => 'The Tjakra Mulawarman (Putra)',
                'type' => 'putra',
                'city' => 'Semarang',
                'address' => 'Jl. Mulawarman, Semarang, Jawa Tengah',
                'description' => 'Kost putra bersih dan strategis di Kota Semarang.',
                'rules' => "1. Jam malam tamu maksimal pukul 22.00 WIB.\n2. Dilarang merokok di dalam kamar.",
                'facilities' => ['WiFi Kencang', 'Parkir Motor', 'CCTV 24 Jam'],
                'bank_name' => 'BCA',
                'bank_account_number' => '8820192837',
                'bank_account_holder' => 'PT Harmoni Properti',
                'whatsapp_number' => '081770609164',
                'is_active' => true,
            ]
        );

        foreach ([['P1','Standard AC',1500000],['P2','Standard AC',1500000]] as [$rn,$rt,$price]) {
            Room::updateOrCreate(
                ['kost_id' => $kostPutra->id, 'room_number' => $rn],
                ['room_type' => $rt, 'price_per_month' => $price, 'size' => '3x3.5 m', 'facilities' => ['AC','Kasur','Lemari'], 'status' => 'tersedia', 'description' => 'Kamar nyaman.']
            );
        }
    }
}
