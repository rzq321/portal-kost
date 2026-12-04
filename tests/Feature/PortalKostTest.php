<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Kost;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalKostTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'sample.png'): UploadedFile
    {
        $pngBinary = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $pngBinary);
    }

    public function test_public_portal_and_detail_pages_are_accessible(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('The Tjakra Mulawarman');

        $kost = Kost::firstOrFail();

        $this->get(route('portal.show', $kost))
            ->assertOk()
            ->assertSee('Pilihan Kamar');
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_create_kost_and_room_with_images(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);

        $kostResponse = $this->actingAs($admin)->post(route('admin.kosts.store'), [
            'name' => 'Kost Anggrek Baru',
            'type' => 'campur',
            'city' => 'Yogyakarta',
            'address' => 'Jl. Kaliurang KM 5',
            'description' => 'Kost bersih dan strategis.',
            'facilities' => ['WiFi Kencang', 'CCTV 24 Jam'],
            'bank_name' => 'BCA',
            'bank_account_number' => '1122334455',
            'bank_account_holder' => 'Admin Kost',
            'is_active' => '1',
            'cover_image' => $this->fakePng('cover.png'),
            'gallery_images' => [$this->fakePng('gallery1.png')],
        ]);

        $kost = Kost::where('name', 'Kost Anggrek Baru')->firstOrFail();
        $kostResponse->assertRedirect(route('admin.kosts.edit', $kost));
        $this->assertCount(2, $kost->images);

        foreach ($kost->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }

        $roomResponse = $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'kost_id' => $kost->id,
            'room_number' => 'C1',
            'room_type' => 'VIP AC',
            'price_per_month' => 1800000,
            'size' => '3.5x4 m',
            'status' => 'tersedia',
            'facilities' => ['AC', 'Kamar Mandi Dalam'],
            'images' => [$this->fakePng('room1.png'), $this->fakePng('room2.png')],
        ]);

        $room = Room::where('kost_id', $kost->id)->firstOrFail();
        $roomResponse->assertRedirect(route('admin.rooms.edit', $room));
        $this->assertCount(2, $room->images);

        foreach ($room->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }
    }

    public function test_user_booking_upload_proof_and_admin_verification_flow(): void
    {
        Storage::fake('public');
        $this->seed();

        $user = User::where('email', 'penyewa@kostku.test')->firstOrFail();
        $admin = User::where('email', 'admin@kostku.test')->firstOrFail();
        $room = Room::where('status', 'tersedia')->firstOrFail();

        // 1. User membuat booking
        $bookingResponse = $this->actingAs($user)->post(route('user.bookings.store', $room), [
            'check_in_date' => now()->addDay()->toDateString(),
            'duration_months' => 2,
            'notes' => 'Bawa motor',
        ]);

        $booking = Booking::where('user_id', $user->id)->firstOrFail();
        $bookingResponse->assertRedirect(route('user.bookings.show', $booking));
        $this->assertEquals('pending_payment', $booking->status);
        $this->assertEquals($room->price_per_month * 2, $booking->total_price);

        // 2. User mengunggah bukti pembayaran
        $this->actingAs($user)->post(route('user.bookings.upload-payment', $booking), [
            'sender_name' => 'Budi Santoso',
            'sender_bank' => 'BCA',
            'transfer_date' => now()->toDateString(),
            'proof_image' => $this->fakePng('bukti.png'),
        ])->assertRedirect(route('user.bookings.show', $booking));

        $booking->refresh();
        $payment = $booking->latestPayment;
        $this->assertEquals('waiting_verification', $booking->status);
        $this->assertNotNull($payment);
        Storage::disk('public')->assertExists($payment->proof_image_path);

        // 3. Admin memverifikasi pembayaran
        $this->actingAs($admin)
            ->post(route('admin.payments.approve', $payment))
            ->assertSessionHas('success');

        $booking->refresh();
        $room->refresh();
        $payment->refresh();

        $this->assertEquals('verified', $payment->status);
        $this->assertEquals('active', $booking->status);
        $this->assertEquals('terisi', $room->status);

        // Tidak boleh menghapus kamar saat masih ada penghuni aktif
        $this->actingAs($admin)
            ->delete(route('admin.rooms.destroy', $room))
            ->assertSessionHas('error');

        // 4. Admin memproses check-out
        $this->actingAs($admin)
            ->post(route('admin.bookings.checkout', $booking))
            ->assertSessionHas('success');

        $booking->refresh();
        $room->refresh();
        $this->assertEquals('completed', $booking->status);
        $this->assertEquals('tersedia', $room->status);
    }

    public function test_admin_can_reject_payment_and_delete_kost_image(): void
    {
        Storage::fake('public');
        $this->seed();

        $user = User::where('email', 'penyewa@kostku.test')->firstOrFail();
        $admin = User::where('email', 'admin@kostku.test')->firstOrFail();
        $room = Room::where('status', 'tersedia')->firstOrFail();

        $this->actingAs($user)->post(route('user.bookings.store', $room), [
            'check_in_date' => now()->addDay()->toDateString(),
            'duration_months' => 1,
        ]);

        $booking = Booking::where('user_id', $user->id)->firstOrFail();

        $this->actingAs($user)->post(route('user.bookings.upload-payment', $booking), [
            'sender_name' => 'Budi Santoso',
            'sender_bank' => 'Mandiri',
            'transfer_date' => now()->toDateString(),
            'proof_image' => $this->fakePng('blur.png'),
        ]);

        $payment = $booking->latestPayment()->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.payments.reject', $payment), [
                'rejection_reason' => 'Foto bukti transfer buram',
            ])
            ->assertSessionHas('success');

        $booking->refresh();
        $payment->refresh();
        $this->assertEquals('rejected', $booking->status);
        $this->assertEquals('rejected', $payment->status);
        $this->assertEquals('Foto bukti transfer buram', $payment->rejection_reason);

        // Pastikan admin bisa menghapus foto kost yang diupload
        $kost = $room->kost;
        $this->actingAs($admin)->put(route('admin.kosts.update', $kost), [
            'name' => $kost->name,
            'type' => $kost->type,
            'city' => $kost->city,
            'address' => $kost->address,
            'description' => $kost->description,
            'bank_name' => $kost->bank_name,
            'bank_account_number' => $kost->bank_account_number,
            'bank_account_holder' => $kost->bank_account_holder,
            'is_active' => '1',
            'cover_image' => $this->fakePng('kost-cover.png'),
        ]);

        $image = $kost->images()->firstOrFail();
        $path = $image->image_path;
        Storage::disk('public')->assertExists($path);

        $this->actingAs($admin)
            ->delete(route('admin.kosts.images.destroy', [$kost, $image]))
            ->assertSessionHas('success');

        Storage::disk('public')->assertMissing($path);
    }
}
