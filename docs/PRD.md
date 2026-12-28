# PRD — Portal Unit Bahasa

**Product Requirements Document**

| Item | Keterangan |
|---|---|
| Nama proyek | Portal Unit Bahasa |
| Institusi | Lingua Center – Unit Bahasa |
| Mata kuliah | UAS Praktikum Interaksi Manusia dan Komputer (IMK) |
| Nama mahasiswa | Nisrina Tiara Mahardika |
| NIM | C030325133 |
| Nomor absen | 27 |
| Program studi | D3 Teknik Informatika |
| Semester | III |
| Dosen pengampu | Arifin Noor Asyikin |
| Status dokumen | Dokumen awal (belum ada pengembangan implementasi) |
| Tanggal penyusunan | 28 Desember 2026 |

> **Catatan integritas:** Dokumen ini merencanakan fitur, struktur data, dan kriteria pengujian.
> Belum ada hasil pengujian, screenshot, atau bukti penggunaan tools yang dilampirkan karena
> implementasi belum dikerjakan. Kolom hasil aktual dikosongkan dan akan diisi sendiri oleh
> pelaksana pada `docs/pengujian.md` dan `docs/log-revisi.md`.

---

## 1. Latar Belakang

Lingua Center – Unit Bahasa menyelenggarakan layanan pembelajaran bahasa dan tes kemampuan
bahasa bagi mahasiswa dan masyarakat umum. Informasi mengenai jadwal tes, tarif, program
pembelajaran, fasilitas, berita, dan pengumuman saat ini tersebar dan belum tersedia dalam satu
kanal digital yang mudah diakses.

Akibatnya:

1. Peserta tes kesulitan mengetahui jadwal tes terbaru, tarif, dan kuota yang tersedia.
2. Calon peserta harus menghubungi petugas secara langsung atau melalui pesan pribadi untuk
   menanyakan detail tes (jenis, waktu, lokasi, biaya, batas pendaftaran).
3. Informasi berita dan pengumuman unit bahasa kurang tersebar secara merata.
4. Profil unit bahasa, visi–misi, program pembelajaran, dan fasilitas belum tampil sebagai
   informasi publik yang tersusun.

Portal Unit Bahasa dibangun sebagai kanal resmi yang menampilkan informasi publik secara
terbuka dan menyediakan area terbatas bagi admin untuk mengelola isi data.

## 2. Tujuan

### 2.1 Tujuan Umum

Membangun portal web informasi Unit Bahasa yang menampilkan jadwal dan detail tes bahasa
beserta konten institusional lainnya kepada publik, serta menyediakan panel admin untuk
mengelola data.

### 2.2 Tujuan Khusus

1. Menampilkan jadwal tes bahasa kepada pengunjung **tanpa harus login**.
2. Menyediakan pencarian tes, filter jenis tes, dan tampilan tarif dalam rupiah.
3. Menampilkan detail tes bahasa (termasuk kuota, lokasi, batas pendaftaran, status).
4. Menampilkan konten publik: hero beranda, sambutan kepala Unit Bahasa, profil institusi,
   visi dan misi, program pembelajaran bahasa, fasilitas, berita, pengumuman, dan kontak.
5. Menyediakan autentikasi admin (login/logout) dan dashboard untuk CRUD pada jadwal tes
   bahasa, berita, pengumuman, profil, program, dan fasilitas.
6. Menerapkan identitas visual dan responsivitas pada lebar 360px dan 1366px sesuai
   panduan desain.
7. Menjaga keamanan dasar aplikasi (otorisasi, validasi input, CSRF, proteksi kredensial).

### 2.3 Batasan (Out of Scope)

- Pendaftaran tes online oleh peserta (formulir pendaftaran, pembayaran) — **tidak** termasuk
  lingkup, hanya menampilkan informasi jadwal/tarif.
- Sistem pembayaran, e-commerce, atau integrasi payment gateway.
- Sertifikat digital, penilaian, atau hasil tes.
- Multi-bahasa (i18n) antarmuka.
- Aplikasi mobile native.

## 3. Persona

### Persona 1 — Calon Peserta Tes (Publik)

| Aspek | Keterangan |
|---|---|
| Nama | Rizky (representasi) |
| Usia | 20 tahun |
| Peran | Mahasiswa yang akan mengikuti TOEFL Prediction |
| Kebutuhan | Mengetahui jadwal tes terdekat, tarif, lokasi, dan batas pendaftaran |
| Perilaku | Mengakses lewat ponsel, mencari kata kunci "TOEFL", membandingkan beberapa tes |
| Kendala | Tidak punya akun, tidak ingin mendaftar hanya untuk melihat informasi |
| Kepuasan | Semua info tes dapat dilihat tanpa login, tarif jelas dalam rupiah |

### Persona 2 — Pengunjung Informasi Umum (Publik)

| Aspek | Keterangan |
|---|---|
| Nama | Ayu (representasi) |
| Usia | 35 tahun |
| Peran | Orang tua / masyarakat yang mencari info program bahasa |
| Kebutuhan | Membaca profil unit, visi–misi, program pembelajaran, fasilitas, dan berita |
| Perilaku | Menelusuri halaman dari beranda, membuka berita dan pengumuman |
| Kendala | Butuh tampilan rapi dan mudah dibaca di layar kecil |
| Kepuasan | Informasi tersusun, responsif, dan dapat dihubungi melalui kontak |

### Persona 3 — Admin Unit Bahasa

| Aspek | Keterangan |
|---|---|
| Nama | Petugas Unit Bahasa (representasi) |
| Peran | Mengelola seluruh isi portal |
| Kebutuhan | Login/logout, melihat dashboard, menambah–mengubah–menghapus data tes, berita, pengumuman, profil, program, fasilitas |
| Perilaku | Mengelola konten berkala menjelang jadwal tes |
| Kendala | Tidak boleh ada perubahan data oleh pihak tanpa login |
| Kepuasan | CRUD berjalan, data tampil langsung di sisi publik |

## 4. Kebutuhan Fungsional

### 4.1 Sisi Publik

| ID | Fitur | Deskripsi |
|---|---|---|
| PF-01 | Hero beranda | Area kepala halaman beranda berisi judul, ringkasan layanan, dan ajakan akses ke jadwal tes |
| PF-02 | Sambutan kepala Unit Bahasa | Tampilkan sambutan/kutipan singkat kepala Unit Bahasa disertai nama dan foto (opsional) |
| PF-03 | Profil institusi | Halaman profil Lingua Center – Unit Bahasa (sejarah, lingkup layanan, kontak) |
| PF-04 | Visi dan misi | Tampilan visi serta daftar misi unit bahasa |
| PF-05 | Program pembelajaran bahasa | Daftar program/kelas bahasa yang tersedia beserta deskripsi singkat |
| PF-06 | Fasilitas | Daftar fasilitas unit bahasa |
| PF-07 | Berita | Daftar berita terbaru dan halaman detail berita |
| PF-08 | Pengumuman | Daftar pengumuman dan halaman detail pengumuman |
| PF-09 | Jadwal tes bahasa & tarif | Daftar jadwal tes bahasa dengan tarif dalam format rupiah |
| PF-10 | Pencarian tes | Pencarian berdasarkan kata kunci nama tes / lokasi |
| PF-11 | Filter jenis tes | Filter: TOEFL Prediction, IELTS Preparation Test, TOEIC Prediction, Tes Kemampuan Bahasa Inggris |
| PF-12 | Detail tes bahasa | Halaman detail tanpa login: nama, bahasa, jenis tes, deskripsi, tanggal, jam mulai, lokasi, tarif, kuota, batas pendaftaran, status |
| PF-13 | Footer dan kontak | Footer berisi identitas unit, navigasi, dan informasi kontak |
| PF-14 | Status tes | Penanda status tes (mis. terbuka / penuh / ditutup) berdasarkan kolom `status` dan batas pendaftaran |

### 4.2 Sisi Admin

| ID | Fitur | Deskripsi |
|---|---|---|
| AF-01 | Login | Form login admin (email + password) dengan proteksi CSRF |
| AF-02 | Logout | Mengakhiri sesi admin |
| AF-03 | Dashboard | Ringkasan data (jumlah tes, berita, pengumuman, program, fasilitas) |
| AF-04 | CRUD jadwal tes bahasa | Create, read, update, delete data pada tabel `language_tests` |
| AF-05 | CRUD berita | Kelola isi berita |
| AF-06 | CRUD pengumuman | Kelola isi pengumuman |
| AF-07 | CRUD profil | Kelola profil institusi, sambutan, visi–misi |
| AF-08 | CRUD program | Kelola program pembelajaran bahasa |
| AF-09 | CRUD fasilitas | Kelola daftar fasilitas |
| AF-10 | Otorisasi | Halaman admin hanya dapat diakses pengguna terautentikasi |

### 4.3 Jenis Tes yang Didukung

Nilai `test_type` pada tabel `language_tests` dibatasi pada salah satu dari:

1. `TOEFL Prediction`
2. `IELTS Preparation Test`
3. `TOEIC Prediction`
4. `Tes Kemampuan Bahasa Inggris`

## 5. Kebutuhan Nonfungsional

| ID | Aspek | Kriteria |
|---|---|---|
| NF-01 | Performa | Waktu muat halaman publik target ≤ 3 detik pada jaringan lokal |
| NF-02 | Responsivitas | Tampilan layak pada lebar **360px** (ponsel) dan **1366px** (laptop) |
| NF-03 | Kompatibilitas database | Skema berjalan pada **MySQL lokal** (pengembangan) dan **PostgreSQL Supabase** (produksi) tanpa perubahan logika query |
| NF-04 | Keamanan | Autentikasi admin, otorisasi rute, CSRF pada seluruh form, hash password, validasi input server-side |
| NF-05 | Keamanan rahasia | `.env`, `APP_KEY`, dan API key **tidak** pernah diunggah/di-commit ke repositori |
| NF-06 | Aksesibilitas dasar | Struktur heading berurutan, teks kontras memadai, gambar memiliki `alt` |
| NF-07 | Konsistensi visual | Mengikuti token desain (warna, font, spasi) pada `docs/prompt-desain.md` |
| NF-08 | Skalabilitas konten | Publikasi perubahan data admin tampil tanpa perubahan kode |
| NF-09 | Ketersediaan | Halaman publik dapat diakses tanpa login dan tanpa JavaScript untuk konten inti |
| NF-10 | Pencatatan | Setiap perubahan terdokumentasi di `docs/log-revisi.md`; pengujian dicatat di `docs/pengujian.md` |

## 6. Sitemap

```
/                                   Beranda (hero, sambutan, visi-misi ringkas, program,
                                     fasilitas ringkas, berita & pengumuman terbaru,
                                     jadwal tes terbaru, footer)
/profil                             Profil institusi
/visi-misi                          Visi dan misi
/program                            Program pembelajaran bahasa
/fasilitas                          Fasilitas
/berita                             Daftar berita
/berita/{slug}                      Detail berita
/pengumuman                         Daftar pengumuman
/pengumuman/{slug}                  Detail pengumuman
/tes-bahasa                         Jadwal tes bahasa + pencarian + filter jenis tes + tarif
/tes-bahasa/{slug}                  Detail tes bahasa (tanpa login)

/login                              Form login admin
/logout                             (POST) logout admin
/admin                              Dashboard admin
/admin/tes-bahasa                   CRUD jadwal tes bahasa
/admin/tes-bahasa/create            Form tambah tes
/admin/tes-bahasa/{id}/edit         Form ubah tes
/admin/berita                       CRUD berita (index/create/edit/delete)
/admin/pengumuman                   CRUD pengumuman
/admin/profil                       CRUD profil, sambutan, visi-misi
/admin/program                      CRUD program
/admin/fasilitas                    CRUD fasilitas
```

Catatan: slug dipakai untuk URL konten publik (berita, pengumuman, tes) agar mudah dibaca.

## 7. Hak Akses

| Rute / Area | Tamu (publik) | Admin | Keterangan |
|---|---|---|---|
| Halaman publik (`/`, `/profil`, `/visi-misi`, `/program`, `/fasilitas`, `/berita*`, `/pengumuman*`, `/tes-bahasa*`) | ✅ | ✅ | Tanpa login |
| `/login` | ✅ | ⛔ (diarahkan ke dashboard) | Sudah login tidak perlu login lagi |
| `/admin/*` | ❌ (302 → `/login`) | ✅ | Dilindungi middleware autentikasi |
| Aksi CRUD (create/update/delete) | ❌ | ✅ | Hanya admin; form memakai `@csrf` |
| `/logout` | ❌ | ✅ | Method POST + CSRF |

## 8. Struktur Data

### 8.1 `language_tests` (modul khusus — wajib)

| Kolom | Tipe (MySQL) | Tipe (PostgreSQL) | Keterangan |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | `BIGINT GENERATED BY DEFAULT AS IDENTITY` | Primary key |
| `name` | `VARCHAR(150)` | `VARCHAR(150)` | Nama tes |
| `language` | `VARCHAR(50)` | `VARCHAR(50)` | Bahasa tes (mis. Inggris) |
| `test_type` | `VARCHAR(50)` | `VARCHAR(50)` | TOEFL Prediction / IELTS Preparation Test / TOEIC Prediction / Tes Kemampuan Bahasa Inggris |
| `description` | `TEXT` | `TEXT` | Deskripsi tes |
| `test_date` | `DATE` | `DATE` | Tanggal pelaksanaan |
| `start_time` | `TIME` | `TIME` | Jam mulai |
| `location` | `VARCHAR(150)` | `VARCHAR(150)` | Lokasi pelaksanaan |
| `fee` | `DECIMAL(12,2)` | `NUMERIC(12,2)` | Tarif dalam rupiah |
| `quota` | `INTEGER` | `INTEGER` | Kuota peserta |
| `registration_deadline` | `DATE` | `DATE` | Batas pendaftaran |
| `status` | `VARCHAR(20)` | `VARCHAR(20)` | Status tes (mis. terbuka/penuh/ditutup) |
| `created_at` | `TIMESTAMP NULL` | `TIMESTAMP NULL` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP NULL` | `TIMESTAMP NULL` | Waktu perubahan |

Format tarif di tampilan: `Rp` + pemisah titik (contoh: `Rp 350.000`), berasal dari `fee`.

### 8.2 Tabel lain (rencana)

| Tabel | Kolom inti | Keterangan |
|---|---|---|
| `users` | `id`, `name`, `email`, `password`, `role`, timestamps | Kredensial admin (password selalu hash) |
| `institution_profiles` | `id`, `hero_title`, `hero_subtitle`, `head_greeting`, `head_name`, `head_photo`, `profile_body`, `vision`, `mission` (JSON/text), `address`, `phone`, `email`, timestamps | Satu baris profil, sambutan, visi–misi, kontak |
| `programs` | `id`, `name`, `description`, `image`, `is_active`, timestamps | Program pembelajaran bahasa |
| `facilities` | `id`, `name`, `description`, `image`, `is_active`, timestamps | Fasilitas |
| `news` | `id`, `title`, `slug`, `body`, `image`, `published_at`, timestamps | Berita |
| `announcements` | `id`, `title`, `slug`, `body`, `published_at`, `expires_at`, timestamps | Pengumuman |

### 8.3 Catatan kompatibilitas MySQL ↔ PostgreSQL

- Gunakan tipe kolom bawaan Laravel (blueprint) sehingga migrasi berjalan di kedua database.
- Hindari `ENUM` bawaan database; gunakan `string` + validasi aplikasi agar identik di MySQL
  dan PostgreSQL.
- Hindari kolom `AUTO_INCREMENT` manual; serahkan pada blueprint.
- Uji query pada MySQL lokal sebelum dijalankan ke PostgreSQL Supabase.

## 9. Kriteria Penerimaan (Acceptance Criteria)

### 9.1 Publik

- [ ] Pengunjung dapat membuka beranda dan melihat hero, sambutan kepala Unit Bahasa,
      visi–misi, program, fasilitas, berita, pengumuman, dan footer.
- [ ] Halaman `/tes-bahasa` menampilkan jadwal tes **tanpa login**.
- [ ] Pencarian dengan kata kunci mengembalikan tes yang relevan (nama/lokasi).
- [ ] Filter jenis tes hanya menampilkan tes pada jenis yang dipilih, termasuk keempat jenis
      yang ditetapkan.
- [ ] Tarif ditampilkan dalam format rupiah.
- [ ] Detail tes dapat dibuka dari daftar tanpa login dan menampilkan seluruh kolom
      `language_tests` yang relevan.
- [ ] Tampilan terbaca pada 360px dan 1366px tanpa overflow horizontal.

### 9.2 Admin

- [ ] Login dengan kredensial benar berhasil; kredensial salah ditolak dengan pesan.
- [ ] Akses `/admin/*` tanpa login dialihkan ke `/login`.
- [ ] Logout mengakhiri sesi dan admin tidak dapat membuka `/admin/*` lagi.
- [ ] Dashboard menampilkan ringkasan data.
- [ ] CRUD jadwal tes berfungsi penuh (tambah, lihat, ubah, hapus) dan perubahan langsung
      terlihat di halaman publik.
- [ ] CRUD berita, pengumuman, profil, program, dan fasilitas berfungsi penuh.
- [ ] Seluruh form admin mengirimkan token CSRF dan validasi input server-side berjalan.

### 9.3 Kualitas & Keamanan

- [ ] Skema migrasi sukses dijalankan pada MySQL lokal.
- [ ] Skema migrasi dijalankan pada PostgreSQL Supabase tanpa perubahan logika query.
- [ ] Tidak ada file `.env` atau API key dalam repositori (dicek `git status`/`gitignore`).
- [ ] Password admin tersimpan dalam bentuk hash.

## 10. Kriteria Selesai (Definition of Done)

Sebuah item dianggap selesai apabila:

1. Kode ditulis mengikuti standar pada `AGENTS.md` (struktur Laravel, PSR, Pint).
2. Fitur berfungsi sesuai kriteria penerimaan pada bagian 9.
3. Dites pada 360px dan 1366px serta dicatat hasil aktualnya di `docs/pengujian.md`
   (tanpa mengarang hasil).
4. Tidak ada perubahan perilaku publik yang rusak (regresi dicek ulang).
5. Perubahan tercatat pada `docs/log-revisi.md`.
6. Tidak ada kredensial/`.env`/API key yang ikut ter-commit.
7. Data contoh (bila ada) dibuat melalui seeder atau admin, bukan hasil manipulasi manual
   tanpa catatan.

## 11. Stack Teknologi

| Lapisan | Teknologi |
|---|---|
| Framework | Laravel 13 |
| Templating | Blade |
| Styling | Tailwind CSS 4 |
| Interaktivitas | Alpine.js 3 |
| Database pengembangan | MySQL lokal |
| Database produksi | PostgreSQL (Supabase) |
| Hosting | Vercel |
| Version control | Git |

## 12. Rencana Pengerjaan

| Fase | Isi | Status |
|---|---|---|
| 0 | Dokumentasi awal (PRD, AGENTS, prompt desain/frontend, log revisi, pengujian, libraries) | Selesai (dokumen) |
| 1 | Konfigurasi database + migrasi `language_tests` + tabel konten | Belum |
| 2 | Rute & halaman publik (beranda, profil, program, fasilitas, berita, pengumuman) | Belum |
| 3 | Modul jadwal tes publik (daftar, cari, filter, detail) | Belum |
| 4 | Autentikasi + dashboard + CRUD admin | Belum |
| 5 | Penyesuaian desain, responsivitas 360/1366, pengujian aktual | Belum |
| 6 | Penyiapan deployment (Supabase + Vercel) | Belum |
