# Hasil Implementasi — Portal Unit Bahasa

**Proyek:** Portal Unit Bahasa · Lingua Center – Unit Bahasa
**Mata kuliah:** UAS Praktik IMK · Nisrina Tiara Mahardika (C030325133, absen 27)
**Tanggal laporan:** 2026-12-29

---

## 1. Ringkasan

Seluruh rencana implementasi pada `docs/PRD.md` telah dikerjakan pada workspace
`D:\laragon\www\portal-unit-bahasa` dengan stack: **Laravel · Blade · Tailwind CSS 4 ·
Alpine.js · Vite · MySQL 8.0.30 (lokal)**. Verifikasi dijalankan dengan perintah artisan,
build aset, dan PHPUnit; seluruh hasil pada laporan ini adalah output aktual — tidak ada
klaim yang belum diuji.

## 2. Cakupan Pekerjaan

### 2.1 Basis data & seeder

- **12 file migrasi** (3 bawaan Laravel + 9 migrasi proyek), memakai API blueprint saja
  sehingga kompatibel MySQL & PostgreSQL:
  `add_is_admin_to_users`, `institution_profiles`, `director_messages`, `vision_missions`,
  `study_programs`, `facilities`, `news`, `announcements`, `language_tests`.
- Tabel `language_tests` **persis 13 kolom** wajib: `id, name, language, test_type,
  description, test_date, start_time, location, fee, quota, registration_deadline, status,
  timestamps` (terverifikasi via `SHOW COLUMNS`).
- **9 model Eloquent** dengan relasi/`fillable`, `LanguageTest` menyediakan `TYPES`,
  `STATUSES`, scope `search`/`ofType`/`ofStatus`/`upcoming`, dan accessor
  `fee_formatted` (`Rp 150.000`).
- **3 seeder**: `AdminSeeder` (akun admin dari env `ADMIN_EMAIL`/`ADMIN_PASSWORD`,
  password selalu `Hash::make`) dan `ContentSeeder` (8 jadwal tes, 5 berita,
  4 pengumuman, 5 program, 6 fasilitas, profil institusi, sambutan kepala unit,
  visi–misi) + `DatabaseSeeder`.

### 2.2 Backend & rute

- **20 file controller**: publik (Beranda, Profil, Visi-Misi, Program, Fasilitas, Berita,
  Pengumuman, Jadwal Tes, Kontak), autentikasi (`LoginController`), dan admin
  (Dashboard, Jadwal Tes, Berita, Pengumuman, Program, Fasilitas, Profil, Sambutan,
  Visi-Misi).
- **56 rute** tercatat di `php artisan route:list`; seluruh rute `/admin/*` berada dalam
  grup `middleware(['auth', 'admin'])` dengan middleware `EnsureUserIsAdmin` (cek `is_admin`,
  non-admin → 403) dan redirect tamu ke `/login`.
- Validasi server-side pada tiap CRUD (termasuk `Rule::in` 4 jenis tes, `fee ≥ 0`,
  `registration_deadline before_or_equal test_date`, slug unik otomatis).
- Helper global `rupiah()`, `tanggal_indo()`, `jam_indo()` di `app/helpers.php`.

### 2.3 Frontend

- Token desain di `resources/css/app.css` (`@theme` Tailwind 4): Deep Emerald `#064E3B`,
  Warm Gold `#D4A373`, Ivory `#F5F7F4`, White, Dark Slate `#1E293B` + font
  **Playfair Display** (headline) & **Plus Jakarta Sans** (body).
- **34 file view**: layout publik (utility bar + navbar Alpine + drawer mobile),
  layout admin (sidebar emerald + menu mobile), halaman login, 13 halaman publik
  (beranda, profil, visi-misi, program, fasilitas, berita + detail, pengumuman + detail,
  jadwal tes + detail, kontak), dan 13 view admin (dashboard + CRUD + konten institusi).
- Modul **Jadwal Tes & Tarif** (modul khusus): pencarian & filter server-side
  (`q`, `test_type`, `status`) via GET, tampilan kartu (mobile) + tabel (desktop),
  ringkasan tarif per jenis tes, detail tes lengkap dengan tarif rupiah.
- **19 file SVG placeholder** di `public/images/` (hero, sambutan, program, fasilitas,
  berita, default) — tanpa dependensi gambar eksternal.
- Ikon berupa SVG inline (komponen `<x-icon>`), tanpa dependensi ikon/jaringan eksternal.

### 2.4 Keamanan

- Seluruh 12 `<form method="POST">` memakai `@csrf`; form ubah/hapus memakai
  `@method('PUT'/'DELETE')`; konfirmasi hapus Alpine.
- 0 penggunaan `{!! !!}` di seluruh view (body konten dirender escaped).
- Password admin selalu hash; `.env` masuk `.gitignore` dan tidak terdeteksi di `git status`.

## 3. Hasil Verifikasi (aktual, 2026-12-29)

| Perintah | Hasil aktual |
|---|---|
| `composer dump-autoload -o` | Sukses — 7099 kelas |
| `php artisan optimize:clear` | Sukses (config, cache, compiled, events, routes, views) |
| `php artisan migrate --seed` | 12 migrasi DONE; `AdminSeeder` & `ContentSeeder` DONE |
| `php artisan route:list` | 56 rute terdaftar tanpa error |
| `npm run build` | Sukses — CSS 44.84 kB (gzip 8.15) · JS 53.44 kB (gzip 18.80) |
| `composer test` | **36 tests, 174 assertions, 0 gagal** |
| `vendor/bin/pint --test` | **passed** |
| HTTP smoke test (`php artisan serve`) | 11 halaman utama + 4 halaman detail/filter → semua **200**; login admin → dashboard **200**; POST tanpa CSRF → **419**; slug tak ada → **404**; injeksi pencarian `' OR 1=1 --` → 200 dengan empty state |
| `git status` / `git check-ignore .env` | `.env` tidak ter-stage dan ter-ignore |

Data hasil seeder terverifikasi: `users 1 · language_tests 8 · news 5 · announcements 4 ·
study_programs 5 · facilities 6 · institution_profiles 1 · director_messages 1 ·
vision_missions 1`.

Rincian per skenario ada di `docs/pengujian.md` (57 LULUS / 0 GAGAL / 10 BELUM DIUJI).

## 4. Deployment ke Vercel (Docker + FrankenPHP)

Konfigurasi deployment sudah dibuat di workspace: `Dockerfile` (multi-stage:
frankenphp PHP 8.4 + `pdo_pgsql`, tahap aset Node 24, tahap `composer install --no-dev`),
`Caddyfile` (document root `/app/public`, entry `public/index.php`),
`.dockerignore` (tanpa `.env`), dan `vercel.json` (service container + rewrite catch-all),
plus trusted proxy HTTPS di `bootstrap/app.php`. Pemeriksaan build lokal (composer validate,
dry-run dependensi produksi, npm build, PHPUnit, Pint, parse `vercel.json`) **lulus**;
`docker build` dan `vercel deploy --prod` **belum diuji** di mesin ini (Docker/CLI belum
tersedia). Panduan lengkap: `docs/deployment.md`.

## 5. Kendala & Penanganan

1. **Env Supabase placeholder menimpa `.env`** — variabel environment level User Windows
   (`DB_CONNECTION=pgsql`, `DB_HOST=YOUR_SUPABASE_HOST...`) menang karena phpdotenv tidak
   menimpa env yang sudah ada. Ditangani dengan menghapus variabel placeholder tersebut dan
   penjagaan kondisional di `bootstrap/app.php` (hanya aktif bila placeholder terdeteksi).
2. **Tailwind 4 menolak `@apply` kelas komponen** — `.btn`/`.card` dipindah ke `@utility`.
3. **Dua bug view Blade** — `@php(...)` inline salah dipasangkan dengan `@endphp` blok, dan
   ekspresi Alpine di atribut komponen Blade (dievaluasi PHP). Keduanya diganti pola yang aman.
4. **Responsivitas 360px/1366px belum teruji** — lingkungan pengujian tidak memiliki browser;
   skenario T-60…T-64 sengaja ditandai *Belum diuji*.
5. **PostgreSQL Supabase belum teruji** — kredensial belum tersedia (T-81, T-82 *Belum diuji*);
   seluruh migrasi memakai blueprint agar siap dijalankan tanpa perubahan.

## 6. Cara Menjalankan

```bash
composer install
npm install && npm run build
php artisan migrate --seed
php artisan serve
```

Login admin: `ADMIN_EMAIL` / `ADMIN_PASSWORD` pada `.env` (lihat `.env.example` untuk
placeholder-nya; **jangan** isi kredensial asli ke file yang di-commit).

## 7. Berkas Kunci

| Lokasi | Isi |
|---|---|
| `Dockerfile`, `Caddyfile`, `.dockerignore`, `vercel.json` | Konfigurasi deployment Vercel (Docker + FrankenPHP) |
| `database/migrations/` | 12 migrasi (kompatibel MySQL & PostgreSQL) |
| `database/seeders/` | `AdminSeeder`, `ContentSeeder`, `DatabaseSeeder` |
| `app/Models/` | 9 model Eloquent |
| `app/Http/Controllers/` | 20 controller (publik, auth, admin) |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Cek login + `is_admin` |
| `resources/views/` | 34 view Blade (layout, partials, publik, admin, auth) |
| `resources/css/app.css` | Token desain `@theme` Tailwind 4 |
| `public/images/` | 19 placeholder SVG |
| `tests/Feature/` | 5 file test (36 skenario) |
| `docs/pengujian.md` | Hasil pengujian per skenario |
| `docs/log-revisi.md` | Riwayat revisi R-001…R-015 |
