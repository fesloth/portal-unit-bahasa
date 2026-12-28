# Prompt Desain — Portal Unit Bahasa

**Untuk:** perancang visual / AI desain (generasi gambar, wireframe, atau moodboard)
**Proyek:** Portal Unit Bahasa — Lingua Center – Unit Bahasa
**Mata kuliah:** UAS Praktik IMK · Nisrina Tiara Mahardika (C030325133, absen 27)

Berkas ini adalah **sumber kebenaran (source of truth)** untuk identitas visual. Setiap
keputusan warna, tipografi, dan tata letak harus mengacu ke sini. Jangan menambah warna atau
font baru tanpa mencatatnya sebagai revisi di `docs/log-revisi.md`.

> Berkas ini berisi **aturan dan prompt perancangan**, bukan klaim hasil. Belum ada render,
> screenshot, atau hasil generasi gambar yang dilampirkan. Bila nanti ada hasil aktual,
> catat pada bagian 8.

---

## 1. Ringkasan Identitas

| Item | Nilai |
|---|---|
| Nama produk | Portal Unit Bahasa |
| Institusi | Lingua Center – Unit Bahasa |
| Karakter | Profesional, akademik, hangat, tepercaya |
| Nada visual | Ketenangan (hijau emerald) + kemewahan halus (emas) + kebersihan (ivory/putih) |
| Audiens | Mahasiswa, calon peserta tes bahasa, masyarakat umum, petugas unit |
| Perangkat target | Ponsel **360px** dan laptop **1366px** |

## 2. Palet Warna (Token Wajib)

| Token | Hex | Nama | Pemakaian utama |
|---|---|---|---|
| `--color-primary` | `#064E3B` | Deep Emerald | Header/navbar aktif, tombol utama, heading aksen, footer, hero overlay |
| `--color-accent` | `#D4A373` | Warm Gold | Aksen sekunder: garis dekoratif, badge, ikon sorotan, hover halus, label "terbuka" |
| `--color-surface` | `#F5F7F4` | Ivory | Latar section berselang-seling, kartu lembut, latar body alternatif |
| `--color-base` | `#FFFFFF` | White | Latar utama halaman, kartu, konten |
| `--color-ink` | `#1E293B` | Dark Slate | Teks utama, judul, teks di atas latar terang |

### Aturan Pemakaian

1. **Rasio warna** perkiraan: 60% permukaan terang (White/Ivory), 30% Deep Emerald,
   10% Warm Gold sebagai aksen.
2. Teks utama selalu **Dark Slate** di atas White/Ivory; teks di atas Deep Emerald selalu
   **White**.
3. Warm Gold hanya sebagai aksen — jangan dipakai sebagai latar besar atau teks panjang.
4. Kombinasi teks–latar harus lolos kontras minimal WCAG AA (4.5:1 untuk teks normal,
   3:1 untuk teks besar).
5. Status tes menggunakan penanda warna yang konsisten, contoh:
   - `terbuka` → hijau emerald/aksen positif
   - `penuh` → abu gelap (Dark Slate)
   - `ditutup` → merah redup (hanya bila ditambahkan sebagai warna status, catat sebagai revisi)
6. Jangan memakai gradient warna di luar palet; bila perlu, gunakan turunan transparansi dari
   Deep Emerald (`rgba(6, 78, 59, α)`).

### Penerapan di Tailwind (token di `resources/css/app.css`)

```css
@theme {
  --color-primary: #064E3B;
  --color-accent: #D4A373;
  --color-surface: #F5F7F4;
  --color-base: #FFFFFF;
  --color-ink: #1E293B;
}
```

## 3. Tipografi

| Peran | Font | Bobot yang dipakai | Contoh pemakaian |
|---|---|---|---|
| Display / judul | **Playfair Display** | 600–700 | H1 hero, judul section, judul berita |
| Teks / UI | **Plus Jakarta Sans** | 400–600 (700 bila perlu) | Paragraf, navigasi, tombol, tabel, form, label |

Aturan:

1. Hanya **dua** font ini. Sisanya memakai fallback sistem (`serif` untuk Playfair,
   `sans-serif` untuk Plus Jakarta Sans).
2. Hierarchy heading:
   - H1 (hero): Playfair Display 700, `clamp` 2rem–3rem
   - H2 (section): Playfair Display 700, 1.75rem–2.25rem
   - H3 (kartu): Plus Jakarta Sans 600, 1.125rem
   - Body: Plus Jakarta Sans 400, 0.9375rem–1rem, line-height 1.6
   - Kecil/meta: Plus Jakarta Sans 400/500, 0.8125rem
3. Panjang baris teks maksimal ±65–75 karakter.
4. Gunakan angka rupiah dengan font yang sama; pemisah titik (Rp 350.000).

## 4. Tata Letak & Spasi

- **Grid:** container max-width 1200–1280px, padding samping 16px (360px) → 24–32px (1366px).
- **Spasi:** skala 8px (`8, 16, 24, 32, 48, 64, 96`). Jarak antar section 48–96px.
- **Radius:** kartu 12–16px, tombol 8–999px (pill untuk tombol utama), gambar 12px.
- **Bayangan:** halus dan jarang (`0 1px 3px rgba(30,41,59,.08)`); hindari bayangan tebal.
- **Ikon:** satu keluarga ikon (outline) dengan stroke konsisten; warna Deep Emerald atau
  Warm Gold.

## 5. Komponen Utama

| Komponen | Spesifikasi |
|---|---|
| Navbar | Latar Deep Emerald atau transparan di atas hero, teks White, logo kiri, menu kanan, tombol "Jadwal Tes" berlatar Warm Gold/Deep Emerald |
| Hero | Latar foto/ilustrasi + overlay Deep Emerald; judul Playfair Display; subjudul Plus Jakarta Sans; 2 tombol aksi (lihat jadwal tes, profil unit) |
| Kartu tes | White, border tipis ivory/slate, judul tes, badge jenis tes (Warm Gold outline), tanggal & lokasi, tarif rupiah menonjol, tombol "Lihat Detail" |
| Kartu berita | Gambar atas, tanggal kecil, judul Playfair, ringkasan 2 baris |
| Badge/status | Pill kecil, teks 12px, latar transparan warna status |
| Tombol utama | Deep Emerald, teks White, hover sedikit lebih terang + sedikit naik |
| Tombol sekunder | Outline Deep Emerald / latar Ivory, teks Deep Emerald |
| Form admin | Label di atas, input border slate, fokus border Deep Emerald, pesan error merah kecil |
| Tabel admin | Header latar Ivory, baris bergantian White/Ivory, aksi ikon teks |
| Footer | Latar Deep Emerald, teks White/White-80, kolom identitas + navigasi + kontak, aksen garis Warm Gold |
| Sambutan kepala unit | Foto (kiri/kanan) + kutipan dengan tanda kutip dekoratif Warm Gold |

## 6. Responsivitas

### 6.1 360px (ponsel)

- Satu kolom; nav menjadi hamburger (Alpine drawer).
- Hero teks rata kiri, ukuran judul turun ke ±2rem.
- Kartu tes/berita menumpuk penuh lebar.
- Tarif dan tanggal tetap terlihat tanpa perlu scroll horizontal.
- Tabel admin menjadi kartu/stacked, atau scroll horizontal terkendali (dengan catatan).
- **Tidak boleh** ada overflow horizontal.

### 6.2 1366px (laptop)

- Kontainer terpusat, ruang samping lega.
- Beranda: section dua kolom (mis. sambutan 7/5, visi-misi 2 kolom).
- Daftar tes: 2–3 kartu per baris; tabel admin full width.
- Navigasi horizontal lengkap.

## 7. Prompt Siap Pakai (untuk AI desain/generasi gambar)

Salin-paste sesuai kebutuhan; ganti `[elemen]` bila perlu.

### 7.1 Prompt moodboard/hero

```
Website landing page hero for a university language center portal called
"Portal Unit Bahasa" at Lingua Center. Elegant academic atmosphere,
deep emerald green (#064E3B) dominant background with soft ivory (#F5F7F4)
sections, warm gold (#D4A373) subtle accents, dark slate (#1E293B) body text.
Serif display headline in Playfair Display style, sans-serif body in
Plus Jakarta Sans style. Photography of students in a language laboratory
and library, soft natural light, calm professional mood, generous white
space, 16:9 composition, no text artifacts.
```

### 7.2 Prompt kartu jadwal tes

```
Clean card component design for a language test schedule list, white card
on ivory background, 14px rounded corners, subtle border, small pill badge
for test type (TOEFL Prediction), date and location with minimal icons,
large price in Indonesian Rupiah, emerald green primary button "Lihat
Detail", warm gold accent line at top, flat modern UI style, Tailwind-like
spacing, 4:3 mockup, no lorem ipsum text.
```

### 7.3 Prompt halaman admin

```
Minimal admin dashboard UI for managing language test schedules, left
sidebar in deep emerald #064E3B with white icons and labels, main area on
ivory #F5F7F4, white data table with alternating rows, dark slate #1E293B
text, warm gold #D4A373 highlight for active menu, rounded inputs, clear
primary action button, professional academic tone, 1366x768 layout, no
chart clutter.
```

### 7.4 Prompt footer & kontak

```
Website footer design for a university language unit, deep emerald green
background, three columns: institution identity, quick navigation, contact
information, white text with warm gold divider line, plus Jakarta Sans
typography, subtle, trustworthy, responsive single column on mobile.
```

### 7.5 Prompt sambutan kepala unit

```
Editorial section design: portrait photo placeholder of a language center
head on the left, quotation mark ornament in warm gold, greeting text in
dark slate on ivory background, serif heading, elegant academic magazine
style, soft shadow, 3:2 aspect ratio.
```

## 8. Hasil Aktual (diisi sendiri — jangan mengarang)

| Tanggal | Jenis hasil (mockup/render/screenshot) | Berkas / tautan | Keterangan | Dikerjakan oleh |
|---|---|---|---|---|
| — | Belum ada | — | Dokumen awal; belum ada hasil generasi desain | — |

## 9. Checklist Desain

- [ ] Hanya 5 warna palet yang dipakai (+ transparansinya).
- [ ] Hanya Playfair Display dan Plus Jakarta Sans yang dipakai.
- [ ] Terbaca pada 360px tanpa scroll horizontal.
- [ ] Terbaca pada 1366px dengan tata letak lega.
- [ ] Kontras teks lolos WCAG AA.
- [ ] Semua status tes memiliki penanda warna yang konsisten.
- [ ] Ikon dan bayangan konsisten di seluruh halaman.
