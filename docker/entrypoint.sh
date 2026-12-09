#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ -n "${DB_HOST:-}" ]; then
  echo "[entrypoint] menunggu database ${DB_HOST}:${DB_PORT:-3306} ..."
  for i in $(seq 1 40); do
    if php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: "3306").";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); exit(0); } catch (Throwable $e) { exit(1); }' >/dev/null 2>&1; then
      echo "[entrypoint] database siap"; break
    fi
    sleep 3
  done
fi

php artisan storage:link --force >/dev/null 2>&1 || true

for i in $(seq 1 10); do
  if php artisan migrate --force --no-interaction; then break; fi
  echo "[entrypoint] migrate gagal, coba lagi (${i}/10)"; sleep 5
done

USERS=$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tr -dc '0-9' || echo 0)
if [ "${USERS:-0}" = "0" ]; then
  echo "[entrypoint] database kosong - menjalankan seeder"
  php artisan db:seed --force --no-interaction || true
fi

php artisan config:cache >/dev/null 2>&1 || true

if apache2ctl configtest 2>&1 | grep -q "Syntax OK"; then
  echo "[entrypoint] Apache berjalan di port ${PORT}"
  exec apache2-foreground
else
  # Jaring pengaman: kalau konfigurasi Apache bermasalah, aplikasi tetap hidup
  # lewat server bawaan PHP agar situs tidak ikut mati.
  echo "[entrypoint] PERINGATAN: konfigurasi Apache tidak valid, memakai server bawaan PHP"
  apache2ctl configtest 2>&1 | tail -5 || true
  export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
  exec php artisan serve --host=0.0.0.0 --port="${PORT}"
fi
