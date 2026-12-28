# AGENTS.md — Standar Kerja Proyek Portal Unit Bahasa

Proyek: **Portal Unit Bahasa** — Lingua Center – Unit Bahasa
Mata kuliah: UAS Praktik IMK · Nisrina Tiara Mahardika (C030325133, absen 27)

Dokumen ini mengatur standar kode, struktur, keamanan, dan alur kerja untuk seluruh agent
(pemrograman, dokumentasi, dan pengujian) yang bekerja di workspace ini.

---

## 0. Setup Awal (Laravel Bootstrap)

<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

> Catatan: bagian bootstrap di atas dipertahankan agar perintah setup Laravel tetap tersedia.
> Jika `laravel/boost` sudah terpasang dan sudah menggantikan bootstrap tersebut, pertahankan
> kedua bagian: instruksi Boost **dan** standar proyek di bawah.

---

## 1. Ruang Lingkup & Identitas

- **Stack wajib:** Laravel 13 · Blade · Tailwind CSS · Alpine.js · MySQL lokal · PostgreSQL
  (Supabase) · Vercel.
- **Jangan** mengganti stack dengan framework/DB lain tanpa persetujuan tertulis.
- Dokumentasi proyek berada di `docs/` dan wajib diperbarui bila ada perubahan perilaku.

## 2. Standar Kode

1. **Bahasa & gaya:** identifier, komentar UI, dan teks pengguna dalam **Bahasa Indonesia**
   (kecuali istilah teknis). Komentar kode ringkas dan menjelakan *mengapa*, bukan *apa*.
2. **Formatting:** jalankan `vendor/bin/pint --test` lalu `vendor/bin/pint` sebelum selesai.
   Jangan menimpa format manual yang sudah diatur Pint.
3. **Naming:**
   - Controller: `XxxController` (singular), metode resource `index, create, store, show, edit, update, destroy`.
   - Model: singular `PascalCase` (`LanguageTest`, `News`, `Announcement`, `Program`, `Facility`).
   - Tabel: plural `snake_case` (`language_tests`, `news`, `announcements`, `programs`,
     `facilities`, `institution_profiles`).
   - Route name: `dot.notation` (`tes-bahasa.index`, `admin.berita.store`).
   - View: `resources/views/<area>/<fitur>.blade.php`.
4. **Eloquent:** gunakan mass assignment terkendali (`fillable`/`guarded`), relasi eksplisit,
   dan query builder tanpa `DB::raw` mentah yang tidak perlu.
5. **Blade:**
   - Gunakan komponen/`@include` untuk bagian berulang (nav, footer, kartu).
   - Escape keluaran dengan `{{ }}`; ` {!! !!} ` hanya untuk konten tepercaya yang sudah
     dibersihkan (mis. body berita dari admin) — jelaskan alasannya dalam komentar.
   - Alpine.js dipakai untuk interaktivitas ringan (drawer menu, filter, tab); konten inti
     tetap terbaca tanpa JavaScript.
6. **CSS:** gunakan utility Tailwind; token warna/font didefinisikan di
   `resources/css/app.css` (`@theme`) sesuai `docs/prompt-desain.md`. Hindari CSS eksternal
   tambahan dan inline style berulang.
7. **JavaScript:** modul Alpine kecil dan lokal; tanpa library berat yang tidak perlu.
8. **Query:** gunakan pagination untuk daftar (berita, pengumuman, tes).
9. **Tanggal/waktu:** simpan sebagai kolom `DATE`/`TIME`/`TIMESTAMP`; format tampilan
   `d M Y` dan jam `H:i` (contoh: `28 Des 2026`, `09:00`).
10. **Mata uang:** `fee` disimpan sebagai angka (`DECIMAL(12,2)`), ditampilkan memakai
    format `Rp` + pemisah titik.
11. **Bahasa PHP:** PHP 8.3+ (environment saat ini 8.4). Gunakan fitur modern; jangan
    menulis kode kompatibilitas PHP < 8.3.

## 3. Struktur Laravel yang Dipakai

```
app/
  Http/Controllers/          Controller publik & admin
  Models/                    Eloquent models
database/
  migrations/                Skema (harus kompatibel MySQL & PostgreSQL)
  seeders/                   Data contoh bila diperlukan
resources/
  css/app.css                Tailwind 4 (@import 'tailwindcss', @theme)
  js/app.js                  Inisialisasi Alpine (bila perlu)
  views/
    layouts/                 app.blade.php, admin.blade.php
    partials/                nav, footer, kartu
    public/                  beranda, profil, program, fasilitas, berita, pengumuman, tes
    admin/                   dashboard, CRUD
routes/
  web.php                    Rute publik + admin (rute admin wajib middleware auth)
  console.php
storage/                     Cache, log, session, upload (jangan commit file sensitif)
docs/                        PRD, prompt, log revisi, pengujian
```

Aturan:

- Rute publik tanpa auth; semua `/admin/*` dalam grup `middleware(['auth', ...])`.
- Validasi lewat **Form Request** atau `$request->validate()` — jangan mempercayai input
  hanya di sisi klien.
- Jangan menaruh logika bisnis di view; view hanya presentasi.
- Jangan membuat file/kategori baru di luar struktur di atas tanpa alasan tercatat.

## 4. Keamanan

1. **Kredensial & rahasia:**
   - **DILARANG** mengunggah/menyalin isi `.env`, `APP_KEY`, password database, atau **API key**
     apa pun ke chat, commit, dokumentasi, atau screenshot.
   - Pastikan `.env` ada di `.gitignore`; bila belum, tambahkan. `.env.example` hanya berisi
     placeholder.
   - Jangan commit `storage/logs/*`, `vendor/`, `node_modules/`, `bootstrap/cache/*.php`.
2. **Autentikasi:**
   - Gunakan sistem auth bawaan Laravel; password **selalu** hash (`Hash::make` / cast
     `hashed`).
   - Rute admin dilindungi middleware `auth`; tamu dialihkan ke `/login`.
   - Login memakai kredensial server-side; `remember me` opsional dan tidak wajib.
   - Rate limit login (middleware `throttle`) bila memungkinkan.
3. **Otorisasi:** hanya user terautentikasi yang boleh melakukan aksi CRUD. Jangan pernah
   menyembunyikan tombol saja sebagai satu-satunya pengaman — proteksi di sisi server.
4. **CSRF:** setiap form (`<form method="POST">`) wajib memakai `@csrf`. Setiap aksi
   perubahan data memakai method spoofing (`@method('PUT'|'PATCH'|'DELETE')`). Jangan
   menonaktifkan `VerifyCsrfToken` untuk rute produksi.
5. **Validasi:** semua input divalidasi di server (tipe, ukuran, required, format). File
   upload (bila ada) dibatasi tipe/ukuran dan disimpan di `storage/app/public`, bukan
   direktori publik bebas.
6. **XSS:** escape output (`{{ }}`). Konten HTML dari admin hanya dirender bila memang
   diperlukan dan sudah dibersihkan.
7. **SQL injection:** selalu lewat Eloquent/query builder parameterized; larangan query
   string concatenation.
8. **Header & sesi:** biarkan konfigurasi keamanan bawaan Laravel; jangan menyetel
   `APP_DEBUG=true` pada lingkungan produksi.
9. **File sensitif:** `composer.lock` dan `package-lock.json` wajib di-commit (reproducible
   build). `.env.*` lain yang berisi rahasia jangan.

## 5. Validasi Data

- Wajib untuk semua input admin.
- `test_type` harus termasuk salah satu dari: `TOEFL Prediction`, `IELTS Preparation Test`,
  `TOEIC Prediction`, `Tes Kemampuan Bahasa Inggris` (validasi `in:`).
- `fee` ≥ 0, `quota` ≥ 0 integer, `test_date`/`registration_deadline` format `Y-m-d`,
  `start_time` format `H:i`.
- `registration_deadline` tidak boleh setelah `test_date` (bila aturan ini dipakai,
  konsisten di validasi dan pesan).
- `status` dibatasi daftar nilai yang disepakati (mis. `terbuka`, `penuh`, `ditutup`).
- Judul/slug berita & pengumuman: `slug` unik dan dibuat otomatis dari judul.
- Panjang teks: `name` ≤ 150 karakter, `location` ≤ 150 karakter, `language` ≤ 50.

## 6. Kompatibilitas MySQL (lokal) & PostgreSQL (Supabase)

- Semua migrasi memakai API blueprint Laravel agar otomatis kompatibel dua-duanya.
- **Jangan** memakai tipe khusus database (`ENUM`, `MEDIUMTEXT`, `JSONB` secara manual,
  `AUTO_INCREMENT` eksplisit, `NOW()` mentah) tanpa fallback aman dua database.
- Gunakan `->string()`, `->text()`, `->integer()`, `->decimal(12,2)`, `->date()`,
  `->time()`, `->timestamps()`, `->boolean()`, `->json()`.
- Nama tabel & kolom huruf kecil, `snake_case`, tanpa karakter khusus.
- Waktu: andalkan `$timestamps` bawaan; jangan bergantung pada zona waktu database.
- Urutan kolom tidak boleh menjadi asumsi logika aplikasi.
- Sebelum mengubah migrasi yang sudah berjalan: buat migrasi **baru** (jangan edit migrasi
  lama yang sudah terpakai).
- Uji pada MySQL lokal terlebih dahulu, lalu jalankan `php artisan migrate` ke Supabase dan
  catat hasilnya di `docs/pengujian.md` (tanpa mengarang hasil).
- Kredensial database hanya di `.env`, tidak pernah di kode/dokumentasi.

## 7. Version Control

- Branch: `master` untuk utama; fitur memakai `fitur/<nama>` bila diperlukan.
- Pesan commit: ringkas, Bahasa Indonesia, berformat `<area>: <perubahan>`
  (contoh: `admin: tambah CRUD jadwal tes`).
- **Sebelum commit:** pastikan tidak ada `.env`, API key, password, atau file rahasia ikut
  ter-stage. Periksa dengan `git status`.
- Jangan commit `node_modules/`, `vendor/`, file build hasil `npm run build` kecuali memang
  dipakai alur deployment yang disepakati.
- Jangan force-push tanpa persetujuan.

## 8. Pengujian & Pencatatan (Integritas Data)

- **Dilarang mengarang hasil pengujian, screenshot, bukti penggunaan tools, atau metrik
  performa.** Semua kolom hasil diisi berdasarkan pengujian nyata yang benar-benar dijalankan.
- Hasil pengujian aktual dicatat di `docs/pengujian.md` (tanggal, lingkungan, langkah,
  hasil, status).
- Perubahan/keputusan dicatat di `docs/log-revisi.md` dengan nomor urut dan tanggal.
- Bila belum diuji, tulis **"Belum diuji"** — jangan mengisi "Lulus" tanpa bukti.
- Perintah pengujian yang tersedia: `composer test` (PHPUnit), `vendor/bin/pint --test`,
  `npm run build`.

## 9. Checklist Singkat Sebelum Menganggap Selesai

- [ ] `vendor/bin/pint` bersih.
- [ ] `composer test` lulus (atau dicatat apa adanya bila gagal/belum jalan).
- [ ] `npm run build` sukses bila ada perubahan aset.
- [ ] Fitur dicek pada 360px dan 1366px.
- [ ] Rute admin terlindungi `auth`; form memakai `@csrf`.
- [ ] Validasi server-side untuk input CRUD.
- [ ] Tidak ada `.env`/API key/password dalam commit.
- [ ] `docs/log-revisi.md` dan `docs/pengujian.md` diperbarui dengan data aktual.

## 10. Referensi Dokumen

| Berkas | Isi |
|---|---|
| `docs/PRD.md` | Kebutuhan produk, sitemap, hak akses, struktur data, kriteria selesai |
| `docs/prompt-desain.md` | Token desain, tipografi, responsivitas, panduan visual |
| `docs/prompt-frontend.md` | Prompt/aturan implementasi Blade + Tailwind + Alpine |
| `docs/log-revisi.md` | Riwayat revisi (diisi aktual) |
| `docs/pengujian.md` | Skenario & hasil pengujian (diisi aktual) |
| `libraries.txt` | Daftar dependensi dan versinya |
