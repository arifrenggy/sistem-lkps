# ---------- 1. Build aset frontend (Vite 7 + Tailwind 4 butuh Node >= 20) ----------
FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# ---------- 2. Runtime Laravel (PHP 8.3 + Apache) ----------
FROM php:8.3-apache

# mod_php hanya kompatibel dengan MPM prefork. Pastikan HANYA prefork yang
# aktif: hapus semua symlink MPM lalu buat ulang prefork saja, sehingga
# error "AH00534: More than one MPM loaded" tidak mungkin terjadi lagi.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libpng-dev libonig-dev libicu-dev libxml2-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring bcmath zip intl gd opcache \
    && rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf \
    && cp /etc/apache2/mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load \
    && cp /etc/apache2/mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf \
    && a2enmod rewrite headers \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Gagal build lebih awal kalau konfigurasi Apache tidak valid, dan tampilkan
# MPM mana saja yang aktif untuk memudahkan diagnosa.
RUN set -eux; \
    ls -l /etc/apache2/mods-enabled/mpm_*; \
    grep -h "^LoadModule mpm" /etc/apache2/apache2.conf /etc/apache2/mods-enabled/*.load > /tmp/mpm.txt || true; \
    cat /tmp/mpm.txt; \
    [ "$(wc -l < /tmp/mpm.txt)" -eq 1 ]; \
    apache2ctl configtest

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-autoloader --no-scripts --no-interaction --prefer-dist --optimize-autoloader

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
EXPOSE 8080
CMD ["/usr/local/bin/entrypoint.sh"]
