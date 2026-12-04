<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public const FACILITY_OPTIONS = [
        'AC',
        'Kipas Angin',
        'Kasur Springbed',
        'Lemari',
        'Meja Belajar',
        'Kamar Mandi Dalam',
        'Kamar Mandi Luar',
        'Water Heater',
        'TV',
        'Kulkas Mini',
        'Balkon Pribadi',
    ];

    public function index(Request $request): View
    {
        $query = Room::with(['kost', 'images']);

        if ($kostId = $request->integer('kost_id')) {
            $query->where('kost_id', $kostId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $rooms = $query->latest('id')->paginate(12)->withQueryString();
        $kosts = Kost::orderBy('name')->get(['id', 'name']);

        return view('admin.rooms.index', compact('rooms', 'kosts'));
    }

    public function create(Request $request): View
    {
        $kosts = Kost::orderBy('name')->get(['id', 'name']);
        $selectedKostId = $request->integer('kost_id');
        $facilityOptions = self::FACILITY_OPTIONS;

        return view('admin.rooms.create', compact('kosts', 'selectedKostId', 'facilityOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRoom($request);

        $room = Room::create([
            'kost_id' => $validated['kost_id'],
            'room_number' => $validated['room_number'],
            'room_type' => $validated['room_type'],
            'price_per_month' => $validated['price_per_month'],
            'size' => $validated['size'] ?? null,
            'description' => $validated['description'] ?? null,
            'facilities' => $validated['facilities'] ?? [],
            'status' => $validated['status'],
        ]);

        $this->handleImageUploads($request, $room);

        return redirect()
            ->route('admin.rooms.edit', $room)
            ->with('success', 'Data kamar dan foto detail kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        $room->load(['kost', 'images']);
        $kosts = Kost::orderBy('name')->get(['id', 'name']);
        $facilityOptions = self::FACILITY_OPTIONS;

        return view('admin.rooms.edit', compact('room', 'kosts', 'facilityOptions'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $this->validateRoom($request);

        $room->update([
            'kost_id' => $validated['kost_id'],
            'room_number' => $validated['room_number'],
            'room_type' => $validated['room_type'],
            'price_per_month' => $validated['price_per_month'],
            'size' => $validated['size'] ?? null,
            'description' => $validated['description'] ?? null,
            'facilities' => $validated['facilities'] ?? [],
            'status' => $validated['status'],
        ]);

        $this->handleImageUploads($request, $room);

        return redirect()
            ->route('admin.rooms.edit', $room)
            ->with('success', 'Data kamar dan foto detail kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->bookings()->where('status', 'active')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus kamar yang sedang ditempati penghuni aktif. Lakukan check-out terlebih dahulu.');
        }

        $room->load('images');

        foreach ($room->images as $image) {
            ImageHelper::delete($image->image_path);
        }

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Kamar beserta seluruh fotonya berhasil dihapus.');
    }

    public function destroyImage(Room $room, RoomImage $image): RedirectResponse
    {
        abort_unless($image->room_id === $room->id, 404);

        ImageHelper::delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Foto kamar berhasil dihapus.');
    }

    private function validateRoom(Request $request): array
    {
        return $request->validate([
            'kost_id' => ['required', 'exists:kosts,id'],
            'room_number' => ['required', 'string', 'max:50'],
            'room_type' => ['required', 'string', 'max:80'],
            'price_per_month' => ['required', 'integer', 'min:100000'],
            'size' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:1500'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:80'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'images.*.max' => 'Ukuran setiap foto detail kamar maksimal 2 MB.',
        ]);
    }

    private function handleImageUploads(Request $request, Room $room): void
    {
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = ImageHelper::upload($file, 'rooms');
                $room->images()->create([
                    'image_path' => $path,
                    'caption' => 'Detail Kamar '.$room->room_number,
                ]);
            }
        }
    }
}
