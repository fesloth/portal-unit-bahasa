# Deployment — Portal Unit Bahasa ke Vercel (Docker + FrankenPHP)

**Proyek:** Portal Unit Bahasa · Lingua Center – Unit Bahasa
**Mata kuliah:** UAS Praktik IMK · Nisrina Tiara Mahardika (C030325133, absen 27)
**Tanggal dokumen:** 2026-12-29
**Status:** konfigurasi selesai dibuat & terverifikasi lokal sejauh yang memungkinkan;
**build image Docker dan deploy nyata ke Vercel BELUM DIUJI** (lihat bagian 9).

> **Aturan integritas:** dokumen ini hanya memuat langkah dan hasil yang benar-benar
> dikerjakan. Tidak ada klaim deployment yang berhasil sebelum benar-benar dijalankan.

---

## 1. Arsitektur

```
Pengguna → Edge Vercel (HTTPS, X-Forwarded-Proto)
              ↓ rewrite /(.*) → service "app"
         Vercel Function (container) — image dari Dockerfile
              ↓
         FrankenPHP (Caddy)  :{$PORT} → root /app/public
              ↓ try_files → index.php
         Laravel 13 → Supabase PostgreSQL (data permanen bersama antar instance)
```

- **Runtime:** container `dunglas/frankenphp:1-php8.4-bookworm` (PHP 8.4 ≥ 8.3 sesuai
  `composer.json`) — menggantikan runtime `vercel-php` lama yang sudah diarsipkan.
- **Document root:** `/app/public` (Caddyfile `root * /app/public`).
- **Entry point:** `public/index.php` (Caddy `php_server { try_files {path} index.php }`);
  file di luar `public/` tidak pernah terlayani langsung.
- **Aset:** dibangun di dalam image (tahap `assets`: `npm ci` + `npm run build`),
  hasilnya disalin ke `/app/public/build`.
- **Dependensi PHP:** `composer install --no-dev` di dalam image (tahap `dependencies`).

## 2. File yang ditambahkan/diubah untuk deployment

| File | Jenis | Isi |
|---|---|---|
| `Dockerfile` | **baru** | Multi-stage: `base` (frankenphp + intl/zip/**pdo_pgsql**) → `assets` (Node 24, npm ci + vite build) → `dependencies` (composer --no-dev) → `runtime` (frankenphp + Caddyfile, USER www-data) |
| `Caddyfile` | **baru** | `:{$PORT:80}` (kontrak port Vercel), root `/app/public`, `php_server try_files → index.php`, encode zstd/gzip |
| `.dockerignore` | **baru** | Mengecualikan `.env`/`.env.*` (kecuali `.env.example`), `.git`, `node_modules`, `vendor`, `public/build`, `design`, `docs`, `tests`, cache runtime |
| `vercel.json` | **baru** | `services.app` (runtime `container`, entrypoint `Dockerfile`) + rewrite catch-all ke service |
| `bootstrap/app.php` | diubah | `$middleware->trustProxies(at: '*')` — percayai header `X-Forwarded-*` proxy Vercel |
| `.env.example` | diubah | Blok komentar daftar env produksi (tanpa nilai rahasia) |
| `docs/deployment.md` | **baru** | Dokumen ini |

`routes/web.php` **tidak diubah**; endpoint bawaan Laravel `/up` dipakai sebagai
health check deployment.

## 3. Prasyarat

- Akun Vercel + repositori GitHub `fesloth/portal-unit-bahasa` (sudah ada, branch `master`).
- Vercel CLI: `npm install -g vercel` (atau `npx vercel@latest`).
- Kredensial Supabase (host, database `postgres`, user, password) — **hanya** disimpan
  sebagai environment variable Vercel, tidak pernah di file yang di-commit.

## 4. Environment variable produksi (isi via Vercel, JANGAN di Git)

Jalankan `vercel env add <NAMA>` untuk tiap baris (atau dashboard Vercel →
Project → Settings → Environment Variables):

| Nama | Nilai/keterangan |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://<domain-aplikasi>` |
| `APP_KEY` | hasil `php artisan key:generate --show` (stabil per environment!) |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | host Supabase (connection string dari Dashboard → Database) |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres` |
| `DB_PASSWORD` | password database Supabase |
| `DB_SSLMODE` | `require` (default config sudah `require`) |
| `SESSION_DRIVER` | `database` (tabel `sessions` sudah ada di Supabase) |
| `SESSION_SECURE_COOKIE` | `true` |
| `CACHE_STORE` | `database` (tabel `cache` sudah ada) |
| `QUEUE_CONNECTION` | `sync` (tidak ada worker queue di kontainer) |
| `LOG_CHANNEL` | `stderr` (log ke log runtime Vercel) |
| `APP_MAINTENANCE_DRIVER` | `database` (opsional; hindari file maintenance) |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | kredensial login admin (sudah ada di DB dari seeder; isi bila ingin menjalankan seeder ulang) |

Catatan:

- Nilai di atas **tanpa rahasia**; kredensial asli hanya ada di env Vercel & `.env` lokal.
- `.env` TIDAK dibaca di container (tidak ikut image karena `.dockerignore`);
  Laravel memakai environment variable runtime.
- `APP_KEY` harus **sama** antar deploy agar cookie/ sesi terenkripsi tetap valid.
- `APP_DEBUG=false` wajib di produksi.

## 5. Menjalankan migrasi (database sudah dimigrasikan & di-seed)

Database Supabase **sudah** dimigrasikan dan di-seed — **jangan** menghapus migration
atau data yang ada. Migrasi berikutnya dijalankan sebagai langkah terpisah, bukan saat
kontainer start (banyak instance bisa start bersamaan):

```bash
# dari mesin lokal, terhubung ke Supabase lewat .env lokal:
php artisan migrate --force
```

atau sebagai step CI terpisah dengan env yang sama. `php artisan migrate --seed`
hanya bila menambah data contoh — jangan diulang pada database produksi yang sudah berisi.

## 6. Penyimpanan state permanen (tanpa filesystem kontainer)

| Jenis state | Penyedia | Alasan |
|---|---|---|
| Data utama (tes, berita, pengumuman, user, dll.) | Supabase PostgreSQL | Bersama antar instance & bertahan setelah deploy ulang |
| Sesi login admin | `SESSION_DRIVER=database` (Supabase) | Kontainer bersifat stateless & bisa berubah instance |
| Cache | `CACHE_STORE=database` (Supabase) | Terbagi antar instance |
| Antrian job | `QUEUE_CONNECTION=sync` | Tidak ada job berjalan; pekerjaan selesai dalam request |
| Log aplikasi | `LOG_CHANNEL=stderr` | Masuk log runtime Vercel, tidak menulis disk |
| File hasil build aset | Dibakar di image (`/app/public/build`) | Dibangun ulang tiap deploy |
| Upload berkas | **Saat ini tidak ada fitur upload** (field gambar berupa path teks ke `public/images/`) | Bila nanti ditambah: pakai object storage eksternal (mis. Vercel Blob) — kontainer tidak punya disk permanen |

## 7. Trusted proxy & HTTPS

`bootstrap/app.php` memanggil `$middleware->trustProxies(at: '*')`:

- Kontainer selalu dilayani HTTP oleh Vercel lalu HTTPS di edge; tanpa konfigurasi ini
  Laravel menganggap request HTTP dan menghasilkan URL `http://` (campuran konten).
- Dengan proxy tepercaya, header `X-Forwarded-Proto: https` dibaca →
  `request()->isSecure()` benar → seluruh URL (navigasi, action form, asset) `https://`,
  dan cookie sesi boleh ditandai secure (`SESSION_SECURE_COOKIE=true`).

## 8. Keamanan (cek sebelum commit)

- `.env` masuk `.gitignore` (terverifikasi: `git check-ignore .env` cocok) dan
  `git status` tidak menampilkannya.
- `.dockerignore` mengecualikan `.env`/`.env.*` sehingga image tidak pernah memuat rahasia.
- `vercel.json` tidak berisi rahasia — hanya konfigurasi routing.
- `APP_DEBUG=false` di produksi; semua rute admin tetap dilindungi middleware
  `auth` + `admin`; form tetap memakai `@csrf` (diuji: `docs/pengujian.md`).

## 9. Hasil pemeriksaan build & kompatibilitas (aktual, 2026-12-29)

| Pemeriksaan | Perintah | Hasil aktual |
|---|---|---|
| Manifest Composer valid & lock sinkron | `composer validate --no-check-publish` | `./composer.json is valid` |
| Dependensi produksi bisa diselesaikan tanpa paket dev | `composer install --no-dev --dry-run` | Sukses — hanya penghapusan paket dev (mis. `fakerphp/faker`, `filp/whoops`) dari 79 paket yang dibiarkan |
| Build aset (setara tahap `assets` Docker) | `npm run build` | Sukses — CSS 44.84 kB (gzip 8.15), JS 53.44 kB (gzip 18.80), 493 ms |
| Aplikasi tetap sehat setelah penambahan trusted proxy | `php artisan test` | **36 tests, 174 assertions, 0 gagal** |
| Format kode | `vendor/bin/pint --test` | passed |
| Konfigurasi Vercel valid | parse `vercel.json` (ConvertFrom-Json) | JSON valid |
| File deployment lengkap | cek keberadaan `Dockerfile`, `Caddyfile`, `vercel.json`, `.dockerignore`, `composer.lock`, `package-lock.json`, `public/index.php` | Semua ADA |
| Aset tidak bocor ke Git | `git check-ignore public/build .env` | Keduanya ter-ignore |
| Build image Docker | `docker build` | **Belum diuji** — Docker tidak terpasang di mesin pengujian |
| Deploy nyata ke Vercel | `vercel deploy --prod` | **Belum diuji** — Vercel CLI/akun belum tersedia di mesin pengujian |

### 9.1 Diagnosa: halaman production tampil polos (audit 2026-12-29)

Diperiksa langsung terhadap `https://portal-unit-bahasa-five.vercel.app`:

**Temuan 1 — URL aset memakai `http://` (penyebab halaman polos).**
HTML produksi memuat `<link rel="stylesheet" href="http://…/build/assets/app-….css">`,
`<script … src="http://…">`, dan seluruh link navigasi `http://`. Browser memblokirnya
sebagai *mixed content* → CSS tidak diterapkan dan Alpine.js tidak termuat → halaman
tampil seperti HTML mentah. Penyebab: `bootstrap/app.php` versi ter-deploy **tidak
memiliki `trustProxies`** (edit pada deployment sebelumnya tidak ikut ter-commit),
sehingga Laravel tidak membaca `X-Forwarded-Proto` dari edge Vercel dan menganggap
request HTTP. *Catatan:* asetnya sendiri sebenarnya valid — CSS/JS ter-serve 200
dengan content-type benar (T-111, T-112).

**Temuan 2 — CSS produksi kehilangan kelas paginasi.**
CSS produksi 35.280 byte tanpa `text-gray-700` (CSS lokal 44.844 byte memuatnya):
tahap `assets` Dockerfile tidak memuat folder `vendor` yang dirujuk `@source` di
`resources/css/app.css`, padahal 8 view memanggil `->links()` → tautan paginasi
tampil tanpa gaya.

**Perbaikan yang sudah disiapkan (belum ter-deploy):**

| File | Perubahan |
|---|---|
| `bootstrap/app.php` | `$middleware->trustProxies(at: '*')` — baca `X-Forwarded-Proto` edge Vercel |
| `app/Providers/AppServiceProvider.php` | `URL::forceScheme('https')` khusus environment `production` (pengaman kedua; lokal tetap http) |
| `Dockerfile` | `COPY --from=dependencies` folder view paginasi Laravel ke tahap `assets`; urutan tahap ditata base → dependencies → assets → runtime |

**Bukti lokal:** simulasi terisolasi tahap `assets` (resources + package + folder
paginasi saja) menghasilkan CSS **40.121 byte** memuat `text-gray-700`, dengan hash JS
`app-CdGuk8vS.js` **identik** produksi; `composer test` 36/36 lulus; `pint` passed.

**Status: perbaikan BELUM diverifikasi di production** — jalankan setelah `git push`
dan deployment selesai (pantau di dashboard Vercel):

```bash
# 1. HTML harus memakai https:// pada link aset (bukan http://)
curl -s https://portal-unit-bahasa-five.vercel.app/ | grep -o 'href="https[^"]*app[^"]*css"'
# 2. CSS produksi harus memuat kelas paginasi
curl -s https://portal-unit-bahasa-five.vercel.app/build/assets/<hash-baru>.css | grep -o 'text-gray-700' | head -1
# 3. Cek manual: halaman publik terstyled, drawer menu Alpine berfungsi,
#    tautan paginasi beranda/admin bergaya (mis. /berita?page=2)
```

Hasil pengujian ulang dicatat pada skenario **T-117** di `docs/pengujian.md`.

## 10. Langkah deployment (perintah selanjutnya)

```bash
# 0. Sekali saja: login Vercel
npx vercel@latest login

# 1. Set proyek & isi environment variable (lihat bagian 4)
npx vercel@latest link
npx vercel@latest env add APP_KEY        # ulangi untuk tiap variabel di bagian 4

# 2. Deploy preview dulu, lalu produksi
npx vercel@latest deploy                 # preview
npx vercel@latest deploy --prod          # produksi
```

Alternatif lewat Git: import repositori `fesloth/portal-unit-bahasa` di dashboard
Vercel — biarkan `Dockerfile`, `Caddyfile`, dan `vercel.json` tetap di root proyek
(bukan monorepo), lalu set environment variables di Settings.

Verifikasi pasca-deploy (jalankan benar-benar, catat hasilnya di `docs/pengujian.md`):

```bash
curl -i https://<domain>/up          # diharapkan 202 (health check Laravel)
curl -i https://<domain>/            # diharapkan 200
curl -i https://<domain>/tes-bahasa  # diharapkan 200
curl -i https://<domain>/login       # diharapkan 200
```

## 11. Troubleshooting

| Gejala | Penyebab | Perbaikan |
|---|---|---|
| 502 | FrankenPHP tidak mendengarkan port Vercel | Pastikan `Caddyfile` memakai `:{$PORT:80}` (jangan diubah) |
| "No application encryption key" | `APP_KEY` tidak ada di env Vercel | `vercel env add APP_KEY`, lalu deploy ulang |
| Error koneksi DB | `DB_*` belum diisi/salah | Cocokkan dengan connection string Supabase; `DB_CONNECTION=pgsql`, `DB_SSLMODE=require` |
| Gagal menulis cache/session | Storage tidak writable atau driver lokal | `storage` sudah di-chown `www-data`; pakai driver `database` (bagian 6) |
| URL `http://` di halaman | Trusted proxy tidak terbaca | Pastikan `trustProxies(at: '*')` di `bootstrap/app.php` (bagian 7) |
| CSS/JS 404 | Aset tidak ikut image | Pastikan tahap `assets` berjalan & `.dockerignore` tidak kecualikan kecuali `public/build` hasil lokal |

## 12. Referensi

- Panduan resmi Vercel: *Deploy Laravel on Vercel with Docker*
  (<https://vercel.com/kb/guide/laravel-php-with-docker>)
- FrankenPHP Docker docs: <https://frankenphp.dev/docs/docker/>
- `docs/pengujian.md` — skenario pengujian (termasuk skenario deployment)
- `docs/log-revisi.md` — riwayat perubahan
