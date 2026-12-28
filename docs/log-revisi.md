# Log Revisi — Portal Unit Bahasa

**Proyek:** Portal Unit Bahasa · Lingua Center – Unit Bahasa
**Mata kuliah:** UAS Praktik IMK · Nisrina Tiara Mahardika (C030325133, absen 27)
**Dosen:** Arifin Noor Asyikin · Semester III · D3 Teknik Informatika

## Cara mengisi

1. Tambahkan baris **paling bawah** dengan nomor urut berikutnya (`R-001`, `R-002`, …).
2. Isi kolom sesuai apa yang **benar-benar** dilakukan.
3. **Jangan** mengarang hasil, screenshot, atau klaim pengujian. Bila belum ada bukti,
   tulis "Belum ada" / "Belum diuji".
4. Perubahan file ikut dicatat minimal pada kolom *File/Bagian*.

Format tanggal: `YYYY-MM-DD`.

## Daftar Revisi

| No. | Tanggal | Jenis | File/Bagian | Uraian Perubahan | Alasan | Oleh | Bukti |
|---|---|---|---|---|---|---|---|
| R-001 | 2026-12-28 | Dokumentasi | `docs/PRD.md` | Pembuatan dokumen PRD awal: latar belakang, tujuan, persona, kebutuhan fungsional/nonfungsional, sitemap, hak akses, struktur data (`language_tests` + tabel konten), kriteria penerimaan, kriteria selesai | Tugas awal UAS Praktik IMK | Nisrina Tiara Mahardika | Dokumen tersimpan di workspace |
| R-002 | 2026-12-28 | Dokumentasi | `AGENTS.md` | Penambahan standar proyek: standar kode, struktur Laravel, keamanan, validasi, CSRF, autentikasi, kompatibilitas MySQL & PostgreSQL, larangan mengunggah `.env`/API key, aturan pencatatan hasil | Menyediakan pedoman kerja agent/mahasiswa | Nisrina Tiara Mahardika | Dokumen tersimpan di workspace |
| R-003 | 2026-12-28 | Dokumentasi | `docs/prompt-desain.md` | Pembuatan prompt desain: palet 5 warna, tipografi Playfair Display + Plus Jakarta Sans, komponen, responsivitas 360px/1366px, prompt siap pakai, tabel hasil aktual kosong | Acuan identitas visual | Nisrina Tiara Mahardika | Dokumen tersimpan di workspace |
| R-004 | 2026-12-28 | Dokumentasi | `docs/prompt-frontend.md` | Pembuatan prompt frontend: aturan Blade/Tailwind/Alpine, prompt halaman, modul tes, autentikasi admin, CRUD, pola komponen, checklist | Acuan implementasi antarmuka | Nisrina Tiara Mahardika | Dokumen tersimpan di workspace |
| R-005 | 2026-12-28 | Dokumentasi | `docs/log-revisi.md` | Pembuatan log revisi ini | Pelacakan perubahan | Nisrina Tiara Mahardika | Dokumen tersimpan di workspace |
| R-006 | 2026-12-28 | Dokumentasi | `docs/pengujian.md` | Pembuatan dokumen pengujian: skenario, template hasil, aturan pencatatan tanpa mengarang | Persiapan pengujian | Nisrina Tiara Mahardika | Dokumen tersimpan di workspace |
| R-007 | 2026-12-28 | Dokumentasi | `libraries.txt` | Pembuatan daftar dependensi aktual (Composer & npm) dari `composer.lock`/`package.json` | Transparansi stack | Nisrina Tiara Mahardika | Dihasilkan dari berkas lock di workspace |
| R-008 | 2026-12-29 | Kode | `database/`, `app/Models/`, `database/seeders/` | Implementasi basis data: 9 migrasi (termasuk `add_is_admin_to_users` dan `language_tests` 13 kolom persis), 9 model Eloquent, `AdminSeeder` (kredensial dari env `ADMIN_EMAIL`/`ADMIN_PASSWORD` + `Hash::make`) dan `ContentSeeder` (8 tes, 5 berita, 4 pengumuman, 5 program, 6 fasilitas, profil/sambutan/visi-misi) | Kebutuhan modul & tabel wajib UAS | Nisrina Tiara Mahardika | `php artisan migrate --seed` sukses 2026-12-29 |
| R-009 | 2026-12-29 | Kode | `app/Http/`, `routes/web.php`, `app/helpers.php` | Implementasi backend: middleware `admin` + alias, `LoginController`, 9 controller publik, 9 controller admin, seluruh rute publik & admin (56 rute), helper `rupiah()`/`tanggal_indo()`/`jam_indo()` | Fitur publik + panel admin | Nisrina Tiara Mahardika | `php artisan route:list` menampilkan 56 rute, 2026-12-29 |
| R-010 | 2026-12-29 | Kode/Desain | `resources/` | Implementasi frontend: token `@theme` Tailwind 4, layout publik/admin/login, 13 view publik, 13 view admin, komponen ikon SVG, partial flash/badge/delete-confirm, 19 placeholder SVG di `public/images/` | Desain sesuai `design/` (Deep Emerald + Warm Gold) | Nisrina Tiara Mahardika | `npm run build` sukses 2026-12-29 |
| R-011 | 2026-12-29 | Bugfix | `resources/css/app.css` | Build gagal: Tailwind 4 menolak `@apply btn`/`@apply card` pada kelas komponen biasa — `.btn` dan `.card` dipindah ke direktif `@utility` | `npm run build` error "Cannot apply unknown utility class `btn`" | Nisrina Tiara Mahardika | `npm run build` sukses setelah perbaikan |
| R-012 | 2026-12-29 | Bugfix | `bootstrap/app.php`, env sistem | Koneksi jatuh ke `pgsql` placeholder Supabase: variabel environment level User Windows menimpa `.env` (phpdotenv tidak menimpa env yang ada). Variabel placeholder `DB_*` level User dihapus dan ditambahkan penjagaan di `bootstrap/app.php` (hanya aktif bila placeholder terdeteksi; lingkungan tes dikecualikan) | `php artisan optimize:clear`/`migrate` gagal "could not translate host name YOUR_SUPABASE_HOST" | Nisrina Tiara Mahardika | `php artisan migrate --seed` sukses setelah perbaikan |
| R-013 | 2026-12-29 | Bugfix | `resources/views/layouts/app.blade.php`, `resources/views/layouts/admin.blade.php` | Dua error view: (a) `@php(...)` inline salah dipasangkan dengan `@endphp` blok sehingga `$navItems` tidak terdefinisi — diganti ekspresi langsung; (b) ekspresi Alpine di atribut `<x-icon :name="...">` dievaluasi sebagai PHP — diganti dua ikon dengan `x-show` | `php artisan test` gagal "Undefined variable $navItems" & "Undefined constant mobileNav" | Nisrina Tiara Mahardika | 25/25 test lulus setelah perbaikan |
| R-014 | 2026-12-29 | Kode | `tests/Feature/` | Pembuatan 6 file test fitur: `PublicPagesTest`, `LanguageTestPublicTest`, `AdminAuthTest`, `AdminCrudTest`, `AdminContentTest` (36 test / 174 assertions) — mengunci skenario T-10 s/d T-52 pada `docs/pengujian.md` | Bukti otomatisasi tanpa mengarang hasil | Nisrina Tiara Mahardika | `composer test` → 36 tests passed, 2026-12-29 |
| R-015 | 2026-12-29 | Dokumentasi | `docs/pengujian.md` | Pengisian hasil pengujian aktual: 50 skenario LULUS, 0 GAGAL, 7 BELUM DIUJI (5 responsivitas butuh browser, 2 Supabase tanpa kredensial) | Pencatatan hasil nyata | Nisrina Tiara Mahardika | Tabel bukti berisi perintah + output aktual |

## Template Revisi Berikutnya

| No. | Tanggal | Jenis | File/Bagian | Uraian Perubahan | Alasan | Oleh | Bukti |
|---|---|---|---|---|---|---|---|
| R-00X | YYYY-MM-DD | Dokumentasi/Kode/Desain/Bugfix | path/file | | | | |
