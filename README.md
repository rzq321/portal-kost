# The Tjakra Mulawarman — Portal Booking Rumah Kost & Sistem Manajemen

Aplikasi web **Monolith Laravel** yang dirancang khusus agar mudah dipelajari dan dimaintenance oleh developer pemula/junior.

## Fitur Utama
1. **Portal Pencarian Rumah Kost:** Filter berdasarkan lokasi, tipe (`Putra`, `Putri`, `Campur`), harga maksimal, dan ketersediaan kamar.
2. **Booking Online & Upload Bukti Pembayaran (User):** Penyewa memilih kamar, mengisi tanggal masuk & durasi, melihat rekening tujuan, serta mengunggah foto bukti transfer (validasi max 2 MB + preview sebelum kirim).
3. **Manajemen Properti & Multi-Foto (Admin):** Admin mengelola data rumah kost beserta foto cover/galeri, serta unit kamar beserta foto detail kamar (`app/Helpers/ImageHelper.php`).
4. **Verifikasi Pembayaran & Manajemen Penghuni (Admin):** Admin memeriksa preview ukuran penuh bukti transfer (Terima/Tolak dengan alasan), memantau jatuh tempo penghuni aktif, pengingat WhatsApp (`wa.me`), dan proses check-out kamar.

## Struktur Penting Proyek
- `app/Helpers/ImageHelper.php` — Helper terpusat untuk upload, hapus, dan URL gambar.
- `app/Http/Controllers/PortalController.php` — Halaman depan & detail rumah kost.
- `app/Http/Controllers/User/BookingController.php` — Proses booking & upload bukti pembayaran penyewa.
- `app/Http/Controllers/Admin/` — Controller Dashboard, CRUD Kost & Foto, CRUD Kamar & Foto, serta Verifikasi Pembayaran.
- `resources/views/` — Seluruh tampilan Blade + Tailwind CSS (tanpa perlu proses build Node/Vite terpisah).

## Cara Menjalankan di Lokal (Windows / XAMPP)

1. Jalankan symlink agar folder `storage/app/public` bisa diakses publik:
   ```bash
   php artisan storage:link
   ```
2. Jalankan migrasi dan data demo (seeder):
   ```bash
   php artisan migrate --seed
   ```
3. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
4. Buka di browser: `http://127.0.0.1:8000`

*(Catatan: Secara default proyek menggunakan database SQLite di `database/database.sqlite` agar langsung jalan tanpa setup MySQL. Untuk memakai MySQL XAMPP, ubah konfigurasi `DB_CONNECTION=mysql` di file `.env`)*

## Akun Demo (Hasil Seeder)
- **Admin Pengelola Kost:** `admin@kostku.test` / password: `password123`
- **Penyewa (User):** `penyewa@kostku.test` / password: `password123`
