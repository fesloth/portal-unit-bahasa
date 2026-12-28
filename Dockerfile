# Portal Unit Bahasa — image produksi Laravel 13 + FrankenPHP untuk Vercel.
# PHP 8.4 memenuhi syarat composer.json (php ^8.3). Ekstensi pdo_pgsql dipasang
# untuk Supabase PostgreSQL; intl & zip dipakai oleh dependensi Laravel.
# Diadaptasi dari panduan resmi Vercel: "Deploy Laravel on Vercel with Docker".
# Urutan tahap: base → dependencies → assets → runtime (setiap tahap yang
# dirujuk dengan COPY --from selalu didefinisikan lebih dulu).

FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_pgsql

WORKDIR /app

# --- Tahap dependensi Composer (dev dependency tidak ikut ke produksi) -----
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

# --no-scripts agar lapisan cache dependensi stabil; hook dijalankan setelah
# seluruh aplikasi tersalin pada langkah berikutnya.
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .

# dump-autoload terakhir menjalankan post-autoload-dump (package:discover).
# Storage/cache views dibuat lebih dulu agar writable oleh www-data.
RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/framework/testing \
        storage/app \
        bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative

# --- Tahap aset: npm ci + vite build (Tailwind CSS 4 + Alpine.js) ----------
# Node 24 dipakai agar sama dengan lingkungan lokal yang terverifikasi (v24.19.0).
FROM node:24-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
# app.css merujuk view paginasi bawaan Laravel lewat @source; folder vendor tidak
# masuk konteks build (.dockerignore), jadi disalin dari tahap dependencies agar
# CSS produksi identik dengan build lokal (gaya link paginasi ikut tergenerasi).
COPY --from=dependencies /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

# --- Tahap runtime --------------------------------------------------------
FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build /app/public/build
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

# Default produksi. Rahasia (APP_KEY, DB_*, ADMIN_*) TIDAK dibakar ke image;
# Vercel menginjeksikannya sebagai environment variable saat kontainer mulai,
# sehingga image tidak perlu dibangun ulang hanya untuk mengganti konfigurasi.
# Session/cache memakai database Supabase (terbagi antar instance); queue sync
# karena aplikasi tidak memiliki worker antrian berjalan di kontainer.
ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
