<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\KostImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KostController extends Controller
{
    public const FACILITY_OPTIONS = [
        'WiFi Kencang',
        'Dapur Bersama',
        'Parkir Motor',
        'Parkir Mobil',
        'CCTV 24 Jam',
        'Mesin Cuci',
        'Ruang Santai',
        'Dispenser Air',
        'Penjaga Kost',
    ];

    public function index(): View
    {
        $kosts = Kost::with(['coverImage', 'images'])
            ->withCount([
                'rooms',
                'rooms as available_rooms_count' => fn ($q) => $q->where('status', 'tersedia'),
            ])
            ->latest('id')
            ->paginate(10);

        return view('admin.kosts.index', compact('kosts'));
    }

    public function create(): View
    {
        $facilityOptions = self::FACILITY_OPTIONS;

        return view('admin.kosts.create', compact('facilityOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateKost($request);

        $kost = Kost::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'type' => $validated['type'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'description' => $validated['description'],
            'rules' => $validated['rules'] ?? null,
            'facilities' => $validated['facilities'] ?? [],
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_holder' => $validated['bank_account_holder'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->handleImageUploads($request, $kost);

        return redirect()
            ->route('admin.kosts.edit', $kost)
            ->with('success', 'Data rumah kost berhasil ditambahkan beserta foto-fotonya.');
    }

    public function edit(Kost $kost): View
    {
        $kost->load(['images', 'rooms.images']);
        $facilityOptions = self::FACILITY_OPTIONS;

        return view('admin.kosts.edit', compact('kost', 'facilityOptions'));
    }

    public function update(Request $request, Kost $kost): RedirectResponse
    {
        $validated = $this->validateKost($request);

        $data = [
            'name' => $validated['name'],
            'type' => $validated['type'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'description' => $validated['description'],
            'rules' => $validated['rules'] ?? null,
            'facilities' => $validated['facilities'] ?? [],
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_holder' => $validated['bank_account_holder'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($kost->name !== $validated['name']) {
            $data['slug'] = $this->generateUniqueSlug($validated['name'], $kost->id);
        }

        $kost->update($data);

        $this->handleImageUploads($request, $kost);

        return redirect()
            ->route('admin.kosts.edit', $kost)
            ->with('success', 'Data rumah kost dan galeri foto berhasil diperbarui.');
    }

    public function destroy(Kost $kost): RedirectResponse
    {
        $hasActiveTenant = $kost->rooms()
            ->whereHas('bookings', fn ($q) => $q->where('status', 'active'))
            ->exists();

        if ($hasActiveTenant) {
            return back()->with('error', 'Tidak dapat menghapus rumah kost yang masih memiliki penghuni aktif. Lakukan check-out terlebih dahulu.');
        }

        $kost->load(['images', 'rooms.images']);

        foreach ($kost->images as $image) {
            ImageHelper::delete($image->image_path);
        }

        foreach ($kost->rooms as $room) {
            foreach ($room->images as $roomImage) {
                ImageHelper::delete($roomImage->image_path);
            }
        }

        $kost->delete();

        return redirect()
            ->route('admin.kosts.index')
            ->with('success', 'Data rumah kost dan seluruh fotonya berhasil dihapus.');
    }

    public function setCoverImage(Kost $kost, KostImage $image): RedirectResponse
    {
        abort_unless($image->kost_id === $kost->id, 404);

        $kost->images()->update(['is_cover' => false]);
        $image->update(['is_cover' => true]);

        return back()->with('success', 'Foto utama rumah kost berhasil diperbarui.');
    }

    public function destroyImage(Kost $kost, KostImage $image): RedirectResponse
    {
        abort_unless($image->kost_id === $kost->id, 404);

        $wasCover = $image->is_cover;
        ImageHelper::delete($image->image_path);
        $image->delete();

        if ($wasCover) {
            $nextImage = $kost->images()->first();
            if ($nextImage) {
                $nextImage->update(['is_cover' => true]);
            }
        }

        return back()->with('success', 'Foto kost berhasil dihapus.');
    }

    private function validateKost(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:putra,putri,campur'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:2000'],
            'rules' => ['nullable', 'string', 'max:2000'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:80'],
            'bank_name' => ['required', 'string', 'max:100'],
            'bank_account_number' => ['required', 'string', 'max:50'],
            'bank_account_holder' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['nullable', 'string', 'max:25'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery_images' => ['nullable', 'array', 'max:5'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'cover_image.max' => 'Ukuran foto utama maksimal 2 MB.',
            'gallery_images.*.max' => 'Ukuran setiap foto galeri maksimal 2 MB.',
        ]);
    }

    private function handleImageUploads(Request $request, Kost $kost): void
    {
        if ($request->hasFile('cover_image')) {
            $kost->images()->update(['is_cover' => false]);
            $path = ImageHelper::upload($request->file('cover_image'), 'kosts');
            $kost->images()->create([
                'image_path' => $path,
                'caption' => 'Foto Utama',
                'is_cover' => true,
            ]);
        }

        if ($request->hasFile('gallery_images')) {
            $hasCover = $kost->images()->where('is_cover', true)->exists();
            foreach ($request->file('gallery_images') as $index => $file) {
                $path = ImageHelper::upload($file, 'kosts');
                $kost->images()->create([
                    'image_path' => $path,
                    'caption' => 'Galeri Kost',
                    'is_cover' => ! $hasCover && $index === 0,
                ]);
                $hasCover = true;
            }
        }
    }

    private function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (Kost::where('slug', $slug)->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
