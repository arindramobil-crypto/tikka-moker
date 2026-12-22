# Dokumentasi Proyek — MGMP Informatika & KKA SMK Kabupaten Mojokerto

> Disimpan dari percakapan pengembangan pada **21 Desember 2026**.

## Ringkasan Proyek
Aplikasi web ringan dan profesional untuk **MGMP Informatika & KKA SMK Kabupaten Mojokerto** (`tikka-moker.org`).

- **Stack:** Laravel 12.12.2 (PHP 8.2.12), Blade Template, Tailwind CSS v4, Alpine.js, SQLite (default lokal).
- **Lokasi Proyek:** `C:\Users\ASUS\.gemini\antigravity\scratch\mgmp-informatika-kka`
- **Domain Produksi:** `https://tikka-moker.org`
- **Server Lokal:** `http://127.0.0.1:8000`

---

## Tahap 1 — Database Migration, Model & Seeder
- **Users** (`database/migrations/0001_01_01_000000_create_users_table.php` & `app/Models/User.php`):
  - Kolom tambahan: `school_name`, `nip`, `role` (`super_admin`, `pengurus`, `anggota`; default `anggota`), `status` (`pending`, `active`, `rejected`; default `pending`), `avatar`.
  - Index pada kolom `role` dan `status`.
  - Relasi: `posts()`, `resources()`, `activityLogs()`.
- **Post** (`posts` & `app/Models/Post.php`): `user_id` (cascade), `type` (`berita`, `pengumuman`), `title`, `slug` (unique/indexed), `content`, `thumbnail`, `is_published`. Relasi: `user()`.
- **Resource** (`resources` & `app/Models/Resource.php`): `user_id` (cascade), `category` (`informatika`, `kka`, `kisi_kisi`, `media_lab`), `title`, `description`, `gdrive_url` (500), `status` (`pending`, `approved`). Relasi: `user()`.
- **Setting** (`settings` & `app/Models/Setting.php`): `key` (unique), `value` (text nullable).
- **ActivityLog** (`activity_logs` & `app/Models/ActivityLog.php`): `user_id` (cascade), `action`, `created_at` (`$timestamps = false`). Relasi: `user()`.
- **DatabaseSeeder** (`database/seeders/DatabaseSeeder.php`): mengisi 5 akun uji (1 `super_admin` aktif, 1 `pengurus` aktif, 1 `anggota` aktif, 2 `anggota` pending), 4 `posts`, 4 `resources`, 4 `settings`, dan 4 `activity_logs`.

---

## Tahap 2 — Autentikasi & RBAC
- **`RoleMiddleware`** (`app/Http/Middleware/RoleMiddleware.php`):
  - Cek login (redirect ke `/login` jika belum).
  - Cek `status === 'active'` (auto-logout + invalidate sesi + pesan error Bahasa Indonesia jika `pending`/`rejected`).
  - Cek `role` sesuai parameter route (`abort(403)` jika tidak diizinkan).
  - Alias `role` didaftarkan di `bootstrap/app.php`.
- **`AuthController`** (`app/Http/Controllers/AuthController.php`): Login (redirect sesuai role), Register (otomatis `role = 'anggota'`, `status = 'pending'`), Logout.
- **Tampilan Auth:** `resources/views/layouts/auth.blade.php`, `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`.

---

## Tahap 3 — Layout Utama & Halaman Publik
- **Frontend:** Alpine.js diinisialisasi di `resources/js/app.js`; font `Plus Jakarta Sans` & `[x-cloak]` di `resources/css/app.css`.
- **Layout:** `resources/views/layouts/app.blade.php` dengan meta tag dinamis **Open Graph** (`og:title`, `og:description`, `og:image`, `og:url`), navbar hamburger Alpine.js (tap target ≥ 44px), dan footer dinamis.
- **Komponen:** `resources/views/components/empty-state.blade.php`.
- **Controller:** `app/Http/Controllers/PublicController.php` (counter statistik beranda di-cache 10 menit dengan `Cache::remember`).
- **Halaman Publik:**
  - `/` — Beranda (Hero, statistik, highlight kategori Bank Modul, berita terkini, pengumuman terbaru).
  - `/berita` & `/berita/{slug}` — Daftar & detail berita (Open Graph dinamis + tombol bagikan WhatsApp).
  - `/pengumuman` — Daftar pengumuman.
  - `/bank-modul` — Filter kategori & pencarian modul Google Drive.

---

## Tahap 4 — Panel Pengurus Inti (`/panel`)
- **Layout:** `resources/views/layouts/panel.blade.php` — sidebar drawer Alpine.js di mobile, toast sukses/error otomatis hilang 4 detik, menu terpisah (`Khusus Admin` hanya tampil untuk `super_admin`).
- **Controllers:**
  - `PanelDashboardController` (`/panel`) — ringkasan guru pending, total berita, pengumuman, modul pending, dan aktivitas terbaru.
  - `UserVerificationController` (`/panel/verifikasi-user`) — tabel desktop & tumpukan card mobile dengan tombol Approve/Reject dan pencatatan `activity_logs`.
  - `PanelPostController` (`/panel/berita`, `/panel/pengumuman`) — CRUD dengan slug unik otomatis, validasi upload thumbnail (JPG/PNG/WebP maks 2 MB), dan pencatatan `activity_logs`.
  - `ResourceModerationController` (`/panel/moderasi-modul`) — filter status, setujui (`approved`), atau hapus modul.

---

## Tahap 5 — Area Super Admin, Area Anggota & Error Kustom
- **Area Super Admin (`/panel/admin/*`, hanya `super_admin`):**
  - `ManageUsersController` (`/panel/admin/kelola-pengurus`) — naik/turunkan role `anggota` ↔ `pengurus` dan hapus akun (melindungi akun `super_admin` sendiri).
  - `SettingController` (`/panel/admin/pengaturan`) — edit pengaturan organisasi (`site_name`, `site_tagline`, `secretariat_address`, `contact_email`, `whatsapp_group_url`).
  - `ActivityLogController` (`/panel/admin/log-aktivitas`) — riwayat aksi berpaginasi.
- **Area Anggota (`/dashboard` & `/modul-saya`):**
  - Layout: `resources/views/layouts/member.blade.php`.
  - `MemberDashboardController` (`/dashboard`) — statistik modul milik sendiri.
  - `MemberResourceController` (`/modul-saya`) — CRUD modul milik sendiri (status otomatis `pending`, proteksi kepemilikan `403`).
- **Halaman Error Kustom:** `resources/views/errors/layout.blade.php`, `403.blade.php`, `404.blade.php`, `500.blade.php`.

---

## Tahap 6 — Profil, Pengaturan Dinamis & Logo/Banner
- **`ProfileController`** (`/profil`) — edit nama, asal SMK, NIP, upload/hapus avatar, dan ganti kata sandi aman (`current_password`).
- **`AppServiceProvider`** membagikan `$siteSettings` (di-cache 10 menit) ke semua view (Header, Footer, Auth, Beranda).
- **`SettingController`** mendukung upload/hapus **Logo MGMP** & **Banner Hero Beranda** serta menampilkan tautan **Grup WhatsApp Resmi** di footer.

## Tahap 7 — Agenda Kegiatan, Presensi & E-Sertifikat
- Tabel & Model: `events` (`Event`) dan `event_attendances` (`EventAttendance`, unique per user/event + nomor sertifikat unik otomatis).
- Publik & Anggota: `/agenda`, `/agenda/{slug}` (form daftar hadir saat presensi dibuka), `/sertifikat-saya`, dan `/sertifikat/{attendance}/cetak` (A4 landscape siap cetak / PDF).
- Panel Pengurus: `/panel/agenda` (CRUD agenda, toggle buka/tutup presensi, rekap peserta, dan export CSV/Excel UTF-8 BOM).

## Tahap 8 — Pencarian/Filter Lanjutan & Export Data Anggota
- `/panel/admin/kelola-pengurus` dilengkapi pencarian (nama/email/asal SMK/NIP), filter peran & status, serta tombol **Export CSV / Excel** (UTF-8 BOM) mengikuti filter aktif.
- `/panel/admin/log-aktivitas` dilengkapi pencarian aksi atau nama pelaku.

---

## Perubahan Domain ke `tikka-moker.org`
- `.env` & `.env.example`: `APP_URL=https://tikka-moker.org`, `MAIL_FROM_ADDRESS="sekretariat@tikka-moker.org"`.
- Semua email seeder, database SQLite aktif, serta placeholder form login/register/pengaturan diubah ke `@tikka-moker.org`.

## Akun Uji (password semua akun: `password`)
| Peran | Status | Email | Redirect |
|---|---|---|---|
| Super Admin | active | `admin@tikka-moker.org` | `/panel` |
| Pengurus | active | `pengurus@tikka-moker.org` | `/panel` |
| Anggota | active | `anggota@tikka-moker.org` | `/dashboard` |
| Anggota | pending | `fauzi.pending@tikka-moker.org` | Ditolak otomatis saat login |
| Anggota | pending | `dewi.pending@tikka-moker.org` | Ditolak otomatis saat login |

## Cara Menjalankan Lokal
```powershell
cd C:\Users\ASUS\.gemini\antigravity\scratch\mgmp-informatika-kka
php artisan storage:link   # jalankan sekali untuk symlink thumbnail
php artisan serve          # buka http://127.0.0.1:8000
```

Untuk build ulang aset frontend setelah mengubah Blade/CSS/JS:
```powershell
npm.cmd run build
```

## Catatan Deploy ke `tikka-moker.org`
- Arahkan document root domain ke folder `public/` aplikasi Laravel.
- Pastikan `.env` produksi menggunakan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://tikka-moker.org`, dan konfigurasi database MySQL/MariaDB bila menggunakan hosting cPanel/VPS.
- Jalankan `php artisan migrate --seed`, `php artisan storage:link`, dan `php artisan optimize`.
