# Prompt Frontend — Portal Unit Bahasa

**Untuk:** agen/coding assistant yang mengimplementasikan tampilan (Blade + Tailwind CSS 4 + Alpine.js)
**Proyek:** Portal Unit Bahasa — Lingua Center – Unit Bahasa
**Mata kuliah:** UAS Praktik IMK · Nisrina Tiara Mahardika (C030325133, absen 27)

Berkas ini berisi prompt siap pakai dan aturan implementasi frontend. Baca bersama
`docs/prompt-desain.md` (visual) dan `AGENTS.md` (standar kode & keamanan).

> Belum ada implementasi/hasil tangkapan layar pada dokumen awal ini. Bukti hasil dicatat
> pada bagian 7 secara aktual.

---

## 1. Konteks Stack

| Lapisan | Versi | Catatan |
|---|---|---|
| Laravel | 13 | Blade templating |
| Tailwind CSS | 4 | Lewat `@tailwindcss/vite`; impor `@import 'tailwindcss';` di `resources/css/app.css` |
| Alpine.js | 3 | Sudah ada di `package.json`; inisialisasi di `resources/js/app.js` |
| Vite | 8 | `npm run dev`, `npm run build` |
| Font | Playfair Display + Plus Jakarta Sans | Dimuat dari Google Fonts di layout |

## 2. Aturan Implementasi

1. **Layout terpusat:** buat `resources/views/layouts/app.blade.php` (publik) dan
   `layouts/admin.blade.php` (admin). Jangan mengulang navbar/footer di tiap view.
2. **Token warna:** gunakan kelas hasil token `@theme` (`text-primary`, `bg-surface`,
   `text-ink`, dst.). Jangan menulis hex warna acak di view.
3. **Font:** judul memakai `font-serif` yang mengarah ke Playfair Display; teks memakai
   `font-sans` Plus Jakarta Sans (sesuaikan `--font-sans`/`--font-serif` di `@theme`).
4. **Interaktivitas Alpine hanya untuk:** drawer menu mobile, filter/pencarian daftar tes,
   tab akordeon, konfirmasi dialog hapus, preview status form. Konten utama tetap terbaca
   tanpa JavaScript.
5. **Escape:** `{{ $x }}` untuk semua output. `{!! !!}` hanya untuk HTML tepercaya dan
   sudah dibersihkan — sertai komentar alasan.
6. **Form:** wajib `@csrf`; aksi update/delete wajib `@method(...)`.
7. **Error:** tampilkan pesan validasi `@error('field') ... @enderror` di bawah input
   terkait.
8. **Empty state:** setiap daftar punya pesan bila kosong ("Belum ada jadwal tes.").
9. **Pagination:** daftar panjang memakai `->links()` bawaan Laravel.
10. **Gambar:** selalu ada atribut `alt`; gunakan aset di `public/` atau rute aset.
11. **Semua teks UI Bahasa Indonesia.**
12. **Tanpa library UI tambahan** (Bootstrap, Tailwind UI berbayar, dsb.) di luar yang
    sudah ada.

## 3. Prompt Siap Pakai

### 3.1 Prompt umum untuk agen coding

```
Kamu mengerjakan proyek Portal Unit Bahasa (Laravel 13 + Blade + Tailwind CSS 4 + Alpine.js).

Aturan wajib:
- Ikuti docs/PRD.md untuk sitemap, hak akses, dan struktur data; ikuti docs/prompt-desain.md
  untuk warna (#064E3B, #D4A373, #F5F7F4, #FFFFFF, #1E293B) dan font (Playfair Display
  untuk judul, Plus Jakarta Sans untuk teks).
- Ikuti AGENTS.md untuk standar kode, keamanan, validasi, CSRF, dan kompatibilitas
  MySQL + PostgreSQL.
- Semua teks UI Bahasa Indonesia. Responsif pada 360px dan 1366px.
- Rute /admin/* dilindungi middleware auth; semua form memakai @csrf dan @method bila perlu.
- Jangan mengunggah/menampilkan isi .env, APP_KEY, password, atau API key apa pun.
- Jangan mengarang hasil pengujian atau screenshot; kosongkan kolom hasil bila belum diuji.

Buat/hentikan: [sebutkan tugas, mis. "halaman /tes-bahasa dengan pencarian dan filter jenis tes"]
```

### 3.2 Prompt halaman beranda (hero + sambutan + ringkasan)

```
Buat halaman beranda resources/views/public/beranda.blade.php dengan layout layouts/app.blade.php:
1. Hero: judul Playfair Display, subjudul, dua tombol ("Lihat Jadwal Tes" ke /tes-bahasa,
   "Profil Unit" ke /profil), latar Deep Emerald overlay.
2. Sambutan kepala Unit Bahasa: foto + kutipan + nama jabatan.
3. Ringkasan visi-misi, 3–4 kartu program, 3–4 kartu fasilitas.
4. Daftar 3 tes bahasa terbaru (nama, jenis tes, tanggal, lokasi, tarif format Rp, tombol detail).
5. 3 berita terbaru dan 3 pengumuman terbaru.
6. Footer dengan kontak.
Gunakan warna token dari @theme, font sesuai ketentuan, responsif 360px (1 kolom, drawer menu
Alpine) dan 1366px (grid multi-kolom). Konten dari controller/view model, bukan hard-coded
kecuali placeholder sementara yang ditandai.
```

### 3.3 Prompt modul jadwal tes bahasa

```
Buat modul jadwal tes bahasa:
- Route GET /tes-bahasa (name: tes-bahasa.index) dan GET /tes-bahasa/{slug|id} (tes-bahasa.show),
  keduanya publik tanpa login.
- Controller LanguageTestController: index menerima parameter q (pencarian nama/lokasi) dan
  test_type (filter), pagination, ordering test_date ascending; show menampilkan detail.
- View daftar: kartu tes berisi name, badge test_type (TOEFL Prediction, IELTS Preparation Test,
  TOEIC Prediction, Tes Kemampuan Bahasa Inggris), test_date + start_time, location,
  fee format "Rp" dengan pemisah titik, kuota, registration_deadline, status.
- Form filter memakai method GET; input pencarian mempertahankan nilai; empty state bila tidak ada hasil.
- View detail: seluruh kolom language_tests yang relevan, tombol kembali.
- Validasi filter di server (test_type harus salah satu dari empat jenis yang sah).
Responsif 360px dan 1366px, teks Bahasa Indonesia.
```

### 3.4 Prompt autentikasi & dashboard admin

```
Buat autentikasi admin sederhana dengan sistem auth bawaan Laravel:
- Rute GET/POST /login (guest), POST /logout (auth).
- Form login: email + password, @csrf, pesan error validasi, throttle login.
- Grup rute /admin/* dengan middleware auth + redirect tamu ke /login.
- Dashboard /admin menampilkan jumlah language_tests, berita, pengumuman, program, fasilitas,
  dan daftar tes terdekat.
- Layout admin: sidebar Deep Emerald, konten Ivory, tabel White.
Jangan menampilkan kredensial di mana pun; password hanya hash.
```

### 3.5 Prompt CRUD admin

```
Buat CRUD resource untuk [language_tests | berita | pengumuman | profil | program | fasilitas]:
- Route resource dengan nama admin.*, semua dalam middleware auth.
- Form Request / $request->validate sesuai aturan validasi di AGENTS.md bagian 5
  (test_type in: empat jenis, fee >= 0, quota integer, tanggal Y-m-d, jam H:i, slug unik).
- Index: tabel + pagination + tombol tambah/ubah/hapus (konfirmasi hapus via Alpine).
- Store/Update: simpan lalu redirect dengan pesan sukses; Destroy: hapus lalu redirect.
- Slug dihasilkan otomatis untuk berita/pengumuman.
- Semua form memakai @csrf dan @method yang benar; pesan error tampil per field.
```

### 3.6 Prompt konten institusional

```
Buat halaman profil, visi-misi, program, fasilitas, daftar+detail berita, daftar+detail
pengumuman, dan footer kontak sesuai sitemap docs/PRD.md. Data diambil dari tabel terkait
(institution_profiles, programs, facilities, news, announcements) lewat controller.
Tampilan mengikuti docs/prompt-desain.md, responsif 360px/1366px, teks Bahasa Indonesia.
```

### 3.7 Prompt pengecekan keamanan frontend

```
Periksa seluruh view dan rute pada proyek ini terhadap:
1. Form tanpa @csrf atau @method yang hilang.
2. Rute admin tanpa middleware auth.
3. Output {!! !!} tanpa sanitasi/komentar alasan.
4. Input tanpa validasi server-side.
5. Kebocoran rahasia (.env, APP_KEY, password, API key) di view/komentar/log.
6. Penggunaan warna/font di luar palet docs/prompt-desain.md.
Laporkan temuan sebagai daftar bernomor beserta lokasi file:baris. Jangan memperbaiki apa pun
tanpa diminta.
```

## 4. Pola Komponen yang Disarankan

| Komponen | Lokasi | Dipakai oleh |
|---|---|---|
| `partials/navbar.blade.php` | nav publik + tombol jadwal tes | semua halaman publik |
| `partials/footer.blade.php` | identitas + navigasi + kontak | semua halaman publik |
| `partials/card-tes.blade.php` | kartu jadwal tes | beranda, `/tes-bahasa` |
| `partials/card-berita.blade.php` | kartu berita | beranda, `/berita` |
| `partials/card-pengumuman.blade.php` | kartu pengumuman | beranda, `/pengumuman` |
| `partials/section-heading.blade.php` | judul section + garis aksen | beranda, halaman konten |
| `layouts/app.blade.php` | shell publik | halaman publik |
| `layouts/admin.blade.php` | shell admin (sidebar) | halaman admin |

## 5. Konvensi Class Tailwind

- Container: `mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8`
- Section: `py-12 md:py-20` (jarak antar section mengikuti skala 8px)
- Judul section: `font-serif text-3xl md:text-4xl font-bold text-ink`
- Tombol utama: `inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-white
  font-semibold transition hover:opacity-90`
- Kartu: `rounded-2xl border border-slate-100 bg-white p-5 shadow-sm`
- Fokus input: `focus:border-primary focus:ring-2 focus:ring-primary/30`

(Nama kelas `primary`, `surface`, `ink`, `accent` berasal dari token `@theme`; sesuaikan
bila penamaan token berubah — catat sebagai revisi.)

## 6. Checklist Frontend

- [ ] Navbar & footer terpusat di layout/partials.
- [ ] Semua form punya `@csrf` (dan `@method` untuk update/delete).
- [ ] Filter/pencarian tes berfungsi dengan GET dan mempertahankan state.
- [ ] Tarif tampil sebagai rupiah (Rp + pemisah titik).
- [ ] Empty state tersedia di setiap daftar.
- [ ] Alpine hanya untuk interaktivitas ringan; konten utama tanpa JS tetap terbaca.
- [ ] Responsif 360px (tanpa overflow horizontal) dan 1366px.
- [ ] Warna & font hanya dari token yang ditetapkan.
- [ ] `npm run build` sukses setelah perubahan aset.

## 7. Hasil Aktual (diisi sendiri — jangan mengarang)

| Tanggal | Item yang dikerjakan | Berkas terkait | Hasil (lulus/gagal/belum diuji) | Bukti (tautan/screenshot) |
|---|---|---|---|---|
| — | Dokumentasi awal frontend | docs/prompt-frontend.md | Belum diuji | — |
