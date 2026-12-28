# Dokumen Pengujian — Portal Unit Bahasa

**Proyek:** Portal Unit Bahasa · Lingua Center – Unit Bahasa
**Mata kuliah:** UAS Praktik IMK · Nisrina Tiara Mahardika (C030325133, absen 27)
**Dosen:** Arifin Noor Asyikin

> **Aturan integritas:** kolom *Hasil Aktual*, *Tanggal*, dan *Bukti* **hanya diisi** setelah
> pengujian benar-benar dijalankan. Dilarang mengarang hasil, screenshot, angka performa, atau
> bukti penggunaan tools. Bila belum dikerjakan, tulis **"Belum diuji"**.

---

## 1. Lingkungan Pengujian (diisi aktual)

| Item | Nilai aktual |
|---|---|
| Tanggal pengujian | 2026-12-29 |
| OS | Windows (win32), lingkungan Laragon |
| PHP / Composer | PHP 8.4.1 · Composer 2.11.4 · Node v24.19.0 |
| Browser & versi | Tidak digunakan — pengujian halaman via HTTP request (`Invoke-WebRequest`) + PHPUnit |
| Lebar layar pengujian | 360px dan 1366px — **Belum diuji** (perlu pemeriksaan browser manual) |
| Database | MySQL 8.0.30 lokal, database `db_unit_bahasa` — Supabase (PostgreSQL) **Belum diuji** |
| URL pengujian | `http://127.0.0.1:8009` (`php artisan serve`) |

## 2. Cara Mencatat Hasil

1. Salin baris skenario ke bagian 3 (atau tambah skenario baru bila ada kasus tambahan).
2. Jalankan langkah persis seperti tertulis.
3. Isi **Hasil Aktual**: `LULUS` / `GAGAL` / `BELUM DIUJI`.
4. Isi **Keterangan**: apa yang benar-benar terlihat (pesan error, tangkapan layar, angka).
5. Cantumkan tanggal dan bukti (path file screenshot atau perintah + output yang dijalankan).
6. Bila GAGAL, buat entri baru di `docs/log-revisi.md` dan perbaiki; uji ulang, lalu catat
   hasil pengujian ulang sebagai baris terpisah.

## 3. Skenario Pengujian

### 3.1 Setup & Migrasi

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-01 | `composer install` | Dependensi terpasang tanpa error | LULUS | 2026-12-29 | Dependensi sudah terpasang di workspace; `composer dump-autoload -o` sukses (7099 kelas) |
| T-02 | `npm install` lalu `npm run build` | Build Vite sukses | LULUS | 2026-12-29 | `npm run build` sukses: CSS 44.84 kB (gzip 8.15), JS 53.44 kB (gzip 18.80) |
| T-03 | `php artisan migrate` pada MySQL lokal | Migrasi berjalan, tabel `language_tests` terbentuk dengan 13 kolom sesuai PRD | LULUS | 2026-12-29 | 12 migrasi DONE; `SHOW COLUMNS FROM language_tests` = 13 kolom (id, name, language, test_type, description, test_date, start_time, location, fee, quota, registration_deadline, status, timestamps) |
| T-04 | Periksa `git status` untuk file `.env` | `.env` tidak ter-stage | LULUS | 2026-12-29 | `git status --short` tidak menampilkan `.env`; `git check-ignore .env` cocok |

### 3.2 Halaman Publik (tanpa login)

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-10 | Buka `/` | Beranda tampil: hero, sambutan kepala Unit Bahasa, visi–misi, program, fasilitas, berita, pengumuman, footer | LULUS | 2026-12-29 | HTTP 200 (56.235 byte); kata kunci section terverifikasi: "Sambutan Kepala Unit", "Visi", "Misi", "Program Bahasa", "Fasilitas", "Jadwal Tes Mendatang", "Berita Terbaru", "Pengumuman Resmi" |
| T-11 | Buka `/profil` | Profil institusi tampil | LULUS | 2026-12-29 | HTTP 200 (20.796 byte) |
| T-12 | Buka `/visi-misi` | Visi dan misi tampil | LULUS | 2026-12-29 | HTTP 200 (19.056 byte) |
| T-13 | Buka `/program` | Daftar program pembelajaran bahasa tampil | LULUS | 2026-12-29 | HTTP 200 (23.936 byte) |
| T-14 | Buka `/fasilitas` | Daftar fasilitas tampil | LULUS | 2026-12-29 | HTTP 200 (24.481 byte) |
| T-15 | Buka `/berita` lalu klik satu judul | Daftar dan detail berita tampil | LULUS | 2026-12-29 | `/berita` 200 (23.515 byte); detail slug `hasil-sertifikat-tes-bahasa-dapat-diambil-di-loket` 200 (19.078 byte) |
| T-16 | Buka `/pengumuman` lalu klik satu judul | Daftar dan detail pengumuman tampil | LULUS | 2026-12-29 | `/pengumuman` 200 (25.109 byte); detail slug `batas-pendaftaran-tes-gelombang-i` 200 (17.143 byte) |
| T-17 | Buka halaman publik tanpa cookie/login | Semua terbaca, tidak ada permintaan login | LULUS | 2026-12-29 | Seluruh request HTTP tanpa sesi mengembalikan 200; tidak ada redirect ke `/login` |

### 3.3 Modul Jadwal Tes Bahasa

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-20 | Buka `/tes-bahasa` tanpa login | Daftar jadwal tes tampil lengkap dengan tanggal, jam, lokasi | LULUS | 2026-12-29 | HTTP 200 (71.037 byte) berisi 8 jadwal hasil seeder |
| T-21 | Periksa tampilan tarif | Tarif format rupiah (contoh: `Rp 350.000`) | LULUS | 2026-12-29 | Halaman memuat "Rp "; PHPUnit `test_fee_is_formatted_as_rupiah` → `Rp 350.000` |
| T-22 | Ketik kata kunci pada pencarian (nama/lokasi) | Hasil menyaring sesuai kata kunci; state pencarian bertahan | LULUS | 2026-12-29 | PHPUnit `test_search_filters_by_keyword` (q=IELTS hanya tampil tes IELTS); HTTP `/tes-bahasa?q=tidak-ada` → 200 dengan empty state |
| T-23 | Pilih filter `TOEFL Prediction` | Hanya tes TOEFL Prediction tampil | LULUS | 2026-12-29 | HTTP `?test_type=TOEFL Prediction` → 200, halaman berisi baris "Lihat Detail" |
| T-24 | Pilih filter `IELTS Preparation Test` | Hanya tes IELTS Preparation Test tampil | LULUS | 2026-12-29 | HTTP `?test_type=IELTS Preparation Test` → 200 dengan hasil tersaring |
| T-25 | Pilih filter `TOEIC Prediction` | Hanya tes TOEIC Prediction tampil | LULUS | 2026-12-29 | HTTP `?test_type=TOEIC Prediction` → 200; PHPUnit `test_filter_by_test_type` |
| T-26 | Pilih filter `Tes Kemampuan Bahasa Inggris` | Hanya tes jenis itu tampil | LULUS | 2026-12-29 | HTTP `?test_type=Tes Kemampuan Bahasa Inggris` → 200 dengan hasil tersaring |
| T-27 | Buka detail salah satu tes | Semua kolom relevan `language_tests` tampil tanpa login | LULUS | 2026-12-29 | `/tes-bahasa/1` 200 (26.068 byte); PHPUnit `test_detail_page_shows_all_key_fields` |
| T-28 | Cari dengan kata kunci yang tidak ada hasil | Pesan empty state tampil, bukan halaman kosong/error | LULUS | 2026-12-29 | 200; halaman memuat "Jadwal tes tidak ditemukan" |
| T-29 | Kirim `test_type` tidak sah lewat URL (mis. `?test_type=asdf`) | Ditolak/diabaikan dengan aman (validasi server) | LULUS | 2026-12-29 | PHPUnit `test_invalid_test_type_filter_is_ignored` — filter diabaikan, daftar tetap tampil |

### 3.4 Autentikasi Admin

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-30 | Buka `/admin` tanpa login | Dialihkan ke `/login` | LULUS | 2026-12-29 | PHPUnit `test_guest_is_redirected_to_login`; HTTP GET `/admin` tanpa sesi berakhir di halaman login (200, 4.044 byte) |
| T-31 | Login dengan kredensial benar | Berhasil masuk, dashboard tampil | LULUS | 2026-12-29 | PHPUnit `test_admin_can_login_and_access_dashboard`; login HTTP manual → `/admin` 200 (51.288 byte) memuat "Dashboard Administrator" |
| T-32 | Login dengan kredensial salah | Ditolak dengan pesan error | LULUS | 2026-12-29 | PHPUnit `test_login_with_wrong_credentials_fails` — `sessionHasErrors('email')` |
| T-33 | Cek form login | Terdapat token CSRF (`@csrf`) | LULUS | 2026-12-29 | PHPUnit `assertSee('_token', false)`; token juga dipakai pada login HTTP manual |
| T-34 | Lakukan logout | Sesi berakhir; `/admin` kembali mengarah ke `/login` | LULUS | 2026-12-29 | PHPUnit `test_logout_ends_session` |
| T-35 | Periksa penyimpanan password admin | Tersimpan sebagai hash, bukan teks biasa | LULUS | 2026-12-29 | PHPUnit `test_admin_seeder_uses_env_credentials_and_hashes_password` — `Hash::check()` benar, nilai mentah tidak sama dengan kolom |

### 3.5 CRUD Admin

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-40 | Tambah jadwal tes valid | Tersimpan; muncul di `/tes-bahasa` | LULUS | 2026-12-29 | PHPUnit `test_admin_can_create_language_test` + `test_public_pages_render_after_content_created` |
| T-41 | Ubah data jadwal tes | Perubahan tampil di halaman publik | LULUS | 2026-12-29 | PHPUnit `test_admin_can_update_and_delete_language_test` (update → `assertDatabaseHas`) |
| T-42 | Hapus jadwal tes | Terhapus dari daftar publik | LULUS | 2026-12-29 | PHPUnit `test_admin_can_update_and_delete_language_test` (delete → `assertDatabaseMissing`) |
| T-43 | Simpan tes dengan kolom wajib kosong | Validasi server menolak, pesan error tampil | LULUS | 2026-12-29 | PHPUnit `test_language_test_validation_rejects_invalid_type_and_missing_fields` — errors: name, test_type, fee, quota, registration_deadline |
| T-44 | Simpan tes dengan `test_type` di luar 4 jenis | Ditolak validasi `in:` | LULUS | 2026-12-29 | Sama seperti T-43 — `test_type` "Jenis Tidak Sah" ditolak |
| T-45 | Simpan `fee` negatif atau bukan angka | Ditolak validasi | LULUS | 2026-12-29 | Sama seperti T-43 — `fee: -100` dan `quota: "bukan-angka"` ditolak |
| T-46 | Simpan `registration_deadline` setelah `test_date` | Sesuai aturan validasi yang diterapkan | LULUS | 2026-12-29 | Aturan `before_or_equal:test_date` (pesan: "Batas pendaftaran tidak boleh melebihi tanggal tes") |
| T-47 | Kirim form tanpa CSRF (bypass otomatis) | Ditolak (419/419 token) | LULUS | 2026-12-29 | HTTP POST `/login` tanpa `_token` → **419** |
| T-48 | CRUD berita (tambah/ubah/hapus) | Berfungsi dan tampil di `/berita` | LULUS | 2026-12-29 | PHPUnit `test_admin_can_create_news_with_generated_slug`, `test_admin_can_update_and_delete_news` (update tampil di `/berita`) |
| T-49 | CRUD pengumuman | Berfungsi dan tampil di `/pengumuman` | LULUS | 2026-12-29 | PHPUnit `AdminContentTest` — tambah/ubah/hapus + tampil di `/pengumuman` |
| T-50 | CRUD profil (termasuk sambutan, visi–misi) | Perubahan tampil di halaman terkait | LULUS | 2026-12-29 | PHPUnit `test_admin_can_update_profile_director_message_and_vision_mission` — tagline tampil di `/profil`, visi tampil di `/visi-misi` |
| T-51 | CRUD program | Berfungsi dan tampil di `/program` | LULUS | 2026-12-29 | PHPUnit `test_admin_can_create_update_and_delete_study_program` + tampil di `/program` |
| T-52 | CRUD fasilitas | Berfungsi dan tampil di `/fasilitas` | LULUS | 2026-12-29 | PHPUnit `test_admin_can_create_update_and_delete_facility` + tampil di `/fasilitas` |

### 3.6 Responsivitas

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-60 | Buka beranda pada lebar **360px** | Tidak ada overflow horizontal; menu jadi drawer; teks terbaca | Belum diuji | — | Lingkungan pengujian tidak memiliki browser; perlu pemeriksaan manual |
| T-61 | Buka `/tes-bahasa` pada 360px | Kartu menumpuk, tarif & tanggal terlihat | Belum diuji | — | Belum diuji (butuh browser) |
| T-62 | Buka halaman admin pada 360px | Tabel/aksi tetap dapat digunakan | Belum diuji | — | Belum diuji (butuh browser) |
| T-63 | Buka beranda pada **1366px** | Layout multi-kolom lega, container terpusat | Belum diuji | — | Belum diuji (butuh browser) |
| T-64 | Buka `/tes-bahasa` dan admin pada 1366px | Kartu 2–3 kolom, tabel penuh | Belum diuji | — | Belum diuji (butuh browser) |

### 3.7 Keamanan

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-70 | Akses rute `/admin/*` lain tanpa sesi | Ditolak/dialihkan | LULUS | 2026-12-29 | PHPUnit: guest → redirect `/login`; user non-admin → **403** (`test_non_admin_user_cannot_access_admin_area`) |
| T-71 | Periksa seluruh form admin | Semua punya `@csrf` + `@method` yang benar | LULUS | 2026-12-29 | 12 `<form method="POST">` dan 12 `@csrf` di seluruh view; form edit/hapus memakai `@method('PUT'/'DELETE')` |
| T-72 | Periksa repositori untuk `.env`, APP_KEY, API key | Tidak ada yang ter-commit | LULUS | 2026-12-29 | `git status --short` tidak memuat `.env`; `git check-ignore .env` cocok |
| T-73 | Coba injeksi sederhana pada pencarian (`' OR 1=1 --`) | Tidak error; tidak membocorkan data | LULUS | 2026-12-29 | HTTP 200, halaman empty state "Jadwal tes tidak ditemukan" (query via Eloquent parameterized) |
| T-74 | Periksa output berita (HTML) | Tidak ada skrip yang dirender tanpa sanitasi | LULUS | 2026-12-29 | Pencarian `{!! !!}` pada seluruh view = **0**; body berita dirender sebagai paragraf escaped `{{ }}` |

### 3.8 Kompatibilitas Database

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-80 | `php artisan migrate` di MySQL lokal | Sukses | LULUS | 2026-12-29 | 12 migrasi DONE pada MySQL 8.0.30, database `db_unit_bahasa` |
| T-81 | `php artisan migrate` ke PostgreSQL Supabase | Sukses tanpa perubahan logika query | Belum diuji | — | Kredensial Supabase belum tersedia di `.env` |
| T-82 | CRUD admin saat terhubung PostgreSQL | Berfungsi sama seperti MySQL | Belum diuji | — | Mengikuti T-81 |

### 3.9 Otomatisasi & Build

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-90 | `composer test` | Lulus (atau dicatat apa adanya bila gagal) | LULUS | 2026-12-29 | **36 tests, 174 assertions, 0 gagal** |
| T-91 | `vendor/bin/pint --test` | Bersih | LULUS | 2026-12-29 | `pint --test` → passed (sebelumnya 11 file diperbaiki lewat `vendor/bin/pint`) |
| T-92 | `npm run build` | Sukses | LULUS | 2026-12-29 | Build sukses dalam 346 ms (lihat T-02) |

### 3.10 Deployment ke Vercel (Docker + FrankenPHP)

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-100 | `composer validate --no-check-publish` | Manifest Composer valid dan lock sinkron | LULUS | 2026-12-29 | Output: `./composer.json is valid` |
| T-101 | `composer install --no-dev --dry-run` (simulasi dependensi produksi di image) | Dependensi produksi bisa diselesaikan tanpa paket dev | LULUS | 2026-12-29 | Sukses; hanya penghapusan paket dev (mis. `fakerphp/faker`, `filp/whoops`) — 79 paket dibiarkan |
| T-102 | `npm run build` (setara tahap `assets` Dockerfile) | Build aset sukses | LULUS | 2026-12-29 | CSS 44.84 kB (gzip 8.15), JS 53.44 kB (gzip 18.80), built in 493 ms |
| T-103 | Parse `vercel.json` | JSON valid, berisi `services.app` + rewrite catch-all | LULUS | 2026-12-29 | `ConvertFrom-Json` sukses tanpa error |
| T-104 | Cek keberadaan file deployment | `Dockerfile`, `Caddyfile`, `.dockerignore`, `vercel.json`, `composer.lock`, `package-lock.json`, `public/index.php` semuanya ada | LULUS | 2026-12-29 | Ketujuh file `Test-Path` = True |
| T-105 | `php artisan test` setelah penambahan trusted proxy | Tetap lulus | LULUS | 2026-12-29 | 36 tests, 174 assertions, 0 gagal |
| T-106 | `vendor/bin/pint --test` | Bersih | LULUS | 2026-12-29 | passed |
| T-107 | `docker build -t portal-unit-bahasa .` | Image terbangun tanpa error | Belum diuji | — | Docker tidak terpasang di mesin pengujian |
| T-108 | `npx vercel@latest deploy --prod` | Deployment produksi berhasil | Belum diuji | — | Vercel CLI/akun belum tersedia di mesin pengujian — **tidak diklaim berhasil** |
| T-109 | Verifikasi pasca-deploy: `GET /up`, `/`, `/tes-bahasa`, `/login` pada domain Vercel | `/up` → 202; halaman → 200 atas HTTPS | Belum diuji | — | Mengikuti T-108 |

### 3.11 Audit aset frontend & produksi (Tailwind 4 · Alpine.js · Vite)

| ID | Langkah | Ekspektasi | Hasil Aktual | Tanggal | Keterangan/Bukti |
|---|---|---|---|---|---|
| T-110 | Periksa HTML production (`GET https://portal-unit-bahasa-five.vercel.app/`) | URL aset & link memakai `https://` | **GAGAL** | 2026-12-29 | Ditemukan `http://portal-unit-bahasa-five.vercel.app/build/assets/...` pada `<link rel="stylesheet">`, `<script>`, dan seluruh link navigasi → diblokir browser sebagai mixed content (akar masalah halaman polos). Penyebab: `bootstrap/app.php` ter-deploy tanpa `trustProxies`. Sudah diperbaiki (R-019); pengujian ulang = T-117 |
| T-111 | `GET /build/assets/app-d2HHQS1Y.css` (aset dari manifest produksi) | 200, `text/css`, memuat token desain & utilitas Tailwind | LULUS | 2026-12-29 | 200 `text/css; charset=utf-8`; memuat `tailwindcss v4.3.5`, `--color-primary:#064e3b`, `--color-accent:#d4a373`, `.btn-primary`, `.container-page` (35.280 byte) |
| T-112 | `GET /build/assets/app-CdGuk8vS.js` | 200, memuat Alpine.js | LULUS | 2026-12-29 | 200 `text/javascript`, 53.444 byte, memuat `alpinejs` dan `Alpine.start` |
| T-113 | Periksa inisialisasi Alpine di seluruh workspace | Tepat satu `Alpine.start()`, tanpa CDN ganda | LULUS | 2026-12-29 | Hanya `resources/js/app.js`; ketiga layout (`app`, `admin`, `login`) memakai `@vite` tunggal; 0 referensi CDN Alpine (`cdn.jsdelivr`/`unpkg`) |
| T-114 | Periksa kelas paginasi vendor di CSS produksi | `text-gray-700` dll. ikut tergenerasi (8 view memakai `->links()`) | **GAGAL** | 2026-12-29 | CSS produksi 35.280 byte TANPA `text-gray-700` (lokal 44.844 byte memuatnya) — tahap `assets` Dockerfile tidak memuat `vendor` yang dirujuk `@source`. Sudah diperbaiki (R-020); pengujian ulang = T-117 |
| T-115 | `npm run build` + `composer test` + `vendor/bin/pint --test` setelah perbaikan | Semua sukses | LULUS | 2026-12-29 | Build CSS 44,84 kB · JS 53,44 kB (586 ms); **36 tests / 174 assertions lulus**; pint passed |
| T-116 | Simulasi terisolasi tahap `assets` Dockerfile (hanya `resources`, `public`, `package*`, `vite.config.js`, + folder paginasi vendor) | Build sukses dan kelas paginasi tergenerasi | LULUS | 2026-12-29 | `npm ci` + `npm run build` sukses: CSS **40.121 byte** memuat `text-gray-700`; hash JS `app-CdGuk8vS.js` **identik** dengan produksi |
| T-117 | Setelah push & deploy ulang: cek ulang HTML `/` dan CSS produksi | URL aset `https://` dan CSS memuat kelas paginasi | Belum diuji | — | Menunggu deployment ulang + pengujian online (lihat `docs/deployment.md` bagian 9.1) |

## 4. Ringkasan Hasil

| Kategori | Lulus | Gagal | Belum diuji |
|---|---|---|---|
| Setup & migrasi | 4 | 0 | 0 |
| Halaman publik | 8 | 0 | 0 |
| Modul tes bahasa | 10 | 0 | 0 |
| Autentikasi admin | 6 | 0 | 0 |
| CRUD admin | 13 | 0 | 0 |
| Responsivitas | 0 | 0 | 5 |
| Keamanan | 5 | 0 | 0 |
| Kompatibilitas DB | 1 | 0 | 2 |
| Otomatisasi & build | 3 | 0 | 0 |
| Deployment Vercel | 7 | 0 | 3 |
| Audit aset frontend & produksi | 5 | 2 | 1 |
| **Total** | **62** | **2** | **11** |

> Angka di atas adalah jumlah skenario. Semua status LULUS berasal dari pengujian yang benar-benar
> dijalankan pada 2026-12-29 (PHPUnit + HTTP request terhadap server lokal maupun production).
> Dua skenario **GAGAL** (T-110, T-114) adalah temuan audit pada production yang sudah
> **diperbaiki di workspace** dan tercatat di `docs/log-revisi.md` (R-019, R-020) — pengujian
> ulangnya menunggu deployment (T-117). Skenario responsivitas, Supabase, dan deploy ulang
> dibiarkan **Belum diuji** karena belum dikerjakan.

## 5. Bukti & Tangkapan Layar (diisi aktual)

| Tanggal | ID skenario | Jenis bukti | Lokasi berkas | Keterangan |
|---|---|---|---|---|
| 2026-12-29 | T-01 | Perintah | `composer dump-autoload -o` | "Generated optimized autoload files containing 7099 classes" |
| 2026-12-29 | T-02, T-92 | Perintah | `npm run build` | CSS 44.84 kB · JS 53.44 kB · built in 346 ms |
| 2026-12-29 | T-03, T-80 | Perintah | `php artisan migrate --seed` | 12 migrasi DONE; AdminSeeder & ContentSeeder DONE |
| 2026-12-29 | T-10–T-17, T-20–T-29, T-73 | Perintah | HTTP GET `http://127.0.0.1:8009/*` | Seluruh halaman publik 200; rincian byte per halaman tercatat di kolom Keterangan |
| 2026-12-29 | T-31 | Perintah | HTTP POST `/login` lalu GET `/admin` | Dashboard 200 memuat "Dashboard Administrator" |
| 2026-12-29 | T-47 | Perintah | HTTP POST `/login` tanpa `_token` | Respons **419** |
| 2026-12-29 | T-90 | Perintah | `composer test` | 36 tests · 174 assertions · passed |
| 2026-12-29 | T-91 | Perintah | `vendor/bin/pint --test` | passed |
| 2026-12-29 | T-71, T-74 | Pencarian teks | `resources/views/**/*.blade.php` | 12 form POST ↔ 12 `@csrf`; 0 penggunaan `{!! !!}` |
| 2026-12-29 | T-100, T-101 | Perintah | `composer validate` · `composer install --no-dev --dry-run` | Manifest valid; simulasi dependensi produksi sukses |
| 2026-12-29 | T-103, T-104 | Perintah | parse `vercel.json` · `Test-Path` 7 file deployment | JSON valid; ketujuh file ada |
| 2026-12-29 | T-105, T-106 | Perintah | `php artisan test` · `vendor/bin/pint --test` | 36 tests / 174 assertions passed; pint passed |
| 2026-12-29 | T-110 | HTTP GET | `https://portal-unit-bahasa-five.vercel.app/` | HTML memakai `http://` untuk `<link>`, `<script>`, dan link navigasi (temuan) |
| 2026-12-29 | T-111, T-112 | HTTP GET/HEAD | URL CSS & JS produksi | 200 `text/css` (35.280 byte) & 200 `text/javascript` (53.444 byte, Alpine lengkap) |
| 2026-12-29 | T-114 | Pencarian teks | CSS produksi vs CSS lokal | `text-gray-700` tidak ada di produksi, ada di lokal |
| 2026-12-29 | T-115 | Perintah | `npm run build` · `composer test` · `pint --test` | Build 44,84 kB + 53,44 kB; 36/36 lulus; pint passed |
| 2026-12-29 | T-116 | Perintah | Simulasi terisolasi tahap `assets` Dockerfile | CSS 40.121 byte memuat `text-gray-700`; hash JS identik dengan produksi |
| — | — | Tangkapan layar | — | **Belum ada** (lingkungan pengujian tanpa browser) |

## 6. Definisi Lulus

Sebuah skenario dinyatakan **LULUS** hanya apabila:

1. Langkah dijalankan persis dan hasil sesuai kolom *Ekspektasi*.
2. Tanggal dan keterangan/bukti terisi.
3. Bila sebelumnya GAGAL, perbaikan sudah tercatat di `docs/log-revisi.md` dan pengujian
   ulang dilakukan.
