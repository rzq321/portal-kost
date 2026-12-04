<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helper terpusat untuk manajemen upload, hapus, dan URL gambar.
 * Semua file disimpan pada disk 'public' (storage/app/public/{folder}).
 */
class ImageHelper
{
    /**
     * Unggah file gambar ke folder tertentu dengan nama unik (UUID).
     */
    public static function upload(UploadedFile $file, string $folder): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString().'.'.$extension;

        return $file->storeAs($folder, $filename, 'public');
    }

    /**
     * Hapus file fisik dari disk public jika ada.
     */
    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Ambil URL gambar yang aman ditampilkan di browser.
     * Jika path kosong, kembalikan placeholder SVG ringan.
     */
    public static function url(?string $path, string $label = 'Foto Kost'): string
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return asset('storage/'.$path);
        }

        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
  <rect width="800" height="500" fill="#eef2ff"/>
  <rect x="300" y="150" width="200" height="140" rx="16" fill="#c7d2fe"/>
  <path d="M320 265 L370 210 L415 250 L445 225 L480 265 Z" fill="#6366f1"/>
  <circle cx="360" cy="190" r="14" fill="#6366f1"/>
  <text x="400" y="335" font-family="sans-serif" font-size="24" font-weight="600" fill="#4338ca" text-anchor="middle">{$safeLabel}</text>
</svg>
SVG;

        return 'data:image/svg+xml;charset=UTF-8,'.rawurlencode($svg);
    }
}
