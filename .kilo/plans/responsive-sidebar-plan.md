# Rencana — Website Profesional Responsif & Sidebar Adaptif

## Tujuan
Membuat tampilan lebih profesional dan responsif, dengan sidebar panel admin yang
menyesuaikan perangkat sehingga **tidak menutupi konten** di layar kecil.

## Temuan (masalah saat ini)
1. `resources/views/layouts/admin.blade.php` — sidebar memakai
   `w-full md:w-72 ... h-screen sticky top-0`. Di ponsel ini menjadi blok
   selebar layar + tinggi penuh (h-screen) yang menutupi/mendorong konten.
2. `resources/views/portal/show.blade.php` memakai class `whatsapp-fab` dan
   `whatsapp-btn`, tetapi **tidak ada definisinya** di `resources/css/app.css`
   (tombol WhatsApp tidak tampil benar).
3. Layout `app.blade.php` belum `overflow-x-hidden` (rawan scroll horizontal
   pada elemen lebar di mobile).

## Perubahan File

### 1. `resources/views/layouts/admin.blade.php` (utama)
Ubah sidebar menjadi **off-canvas drawer** di layar kecil, tetap fixed di desktop:
- `<aside>`: `fixed inset-y-0 left-0 z-40 w-72 -translate-x-full transition-transform
  duration-300 lg:translate-x-0 lg:static lg:h-screen` + `overflow-y-auto`.
- `<main>`: tambah `lg:ml-72` agar konten bergeser di desktop (aside static di lg).
- Tambah **top bar mobile** (sticky, hanya `< lg`) berisi tombol hamburger
  (`#sidebarToggle`, `aria-label="Buka menu"`), brand, dan link "Lihat Portal".
- Tambah **backdrop** `#sidebarBackdrop` (fixed inset-0 bg-black/40 z-30 hidden)
  untuk menutup drawer saat area luar diklik.
- Tambah `<script>` kecil: toggle drawer, tutup saat klik backdrop / tekan Escape /
  klik salah satu link nav; sinkronkan `aria-expanded`.

### 2. `resources/css/app.css`
- Definisikan `.whatsapp-fab` (tombol bulat hijau fixed kanan-bawah, z-40,
  shadow, hover scale) dan `.whatsapp-btn` (tombol hijau inline).
- Tambah `body { overflow-x: hidden; }` dan util transisi drawer bila perlu.

### 3. Polish responsivitas ringan (tanpa mengubah alur)
- `resources/views/layouts/app.blade.php`: pastikan `overflow-x-hidden` pada body.
- `resources/views/portal/index.blade.php`: rapikan grid hero & form filter di
  breakpoint kecil (sudah cukup, hanya penyesuaian jarak).
- Tabel admin & dashboard sudah dibungkus `overflow-x-auto` — biarkan.

## Verifikasi
1. `php artisan serve` lalu buka `http://127.0.0.1:8000/admin`.
2. Di DevTools (lebar ~375px): sidebar **tersembunyi**, konten tidak tertutup;
   hamburger membuka drawer; klik backdrop/link menutup.
3. Di desktop (>1024px): sidebar tampil statis di kiri, konten bergeser.
4. Buka detail kost: tombol WhatsApp (FAB) tampil di kanan-bawah.
5. `npm run build` (Vite) untuk memastikan CSS ter-compile tanpa error.

## Catatan
Tidak mengubah controller/route/model. Hanya layer view + CSS.