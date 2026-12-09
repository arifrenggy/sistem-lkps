#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# --- Pastikan hanya MPM prefork yang aktif (mod_php hanya jalan dengan prefork).
# Kalau ada lebih dari satu MPM, Apache gagal start dengan
# "AH00534: More than one MPM loaded". Diperiksa saat runtime juga, bukan hanya
# saat build, supaya container tetap bisa naik.
MODS=/etc/apache2/mods-enabled
mapfile -t MPM_LOADS < <(grep -l '^LoadModule mpm' "$MODS"/*.load 2>/dev/null || true)
echo "[entrypoint] MPM terdeteksi: ${#MPM_LOADS[@]}"
for f in "${MPM_LOADS[@]}"; do
  if [ -n "$f" ]; then echo "[entrypoint]   - $f"; fi
done

if [ "${#MPM_LOADS[@]}" -ne 1 ]; then
  for f in "$MODS"/mpm_*.load "$MODS"/mpm_*.conf; do
    [ -e "$f" ] || continue
    case "$f" in
      *mpm_prefork*) : ;;
      *) echo "[entrypoint] menonaktifkan $f"; rm -f "$f" ;;
    esac
  done
fi

if ! grep -q '^LoadModule mpm_prefork' "$MODS/mpm_prefork.load" 2>/dev/null; then
  echo "[entrypoint] mengaktifkan mpm_prefork"
  if [ -f /etc/apache2/mods-available/mpm_prefork.load ]; then
    cp /etc/apache2/mods-available/mpm_prefork.load "$MODS/mpm_prefork.load"
    cp /etc/apache2/mods-available/mpm_prefork.conf "$MODS/mpm_prefork.conf" 2>/dev/null || true
  else
    echo 'LoadModule mpm_prefork_module /usr/lib/apache2/modules/mod_mpm_prefork.so' > "$MODS/mpm_prefork.load"
  fi
fi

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
echo "[entrypoint] jumlah pengguna di database: ${USERS:-0}"
if [ "${USERS:-0}" -le 5 ] && [ "${USERS:-0}" -gt 0 ]; then
  echo "[entrypoint] akun terdaftar: $(php artisan tinker --execute='echo \App\Models\User::query()->get()->map(fn($u) => $u->email." (".$u->role.")")->implode(", ");' 2>/dev/null || echo "-")"
fi
# Pengosongan data aplikasi sekali jalan, dipakai saat menyiapkan sistem
# untuk uji coba dari nol. Akun pengguna dan tabel internal Laravel tetap
# disimpan. Penanda mencegah pengosongan terulang di deploy berikutnya.
RESET_MARKER=/var/www/html/storage/app/.data-reset
if [ "${LKPS_RESET_DATA:-0}" = "1" ] && [ ! -f "$RESET_MARKER" ]; then
  echo "[entrypoint] mengosongkan data aplikasi (akun pengguna tetap disimpan)"
  php artisan tinker --execute='
$keep = ["users","migrations","sessions","cache","cache_locks","jobs","job_batches","failed_jobs","password_reset_tokens"];
$db = \Illuminate\Support\Facades\DB::connection();
$db->statement("SET FOREIGN_KEY_CHECKS=0");
$cleared = [];
foreach ($db->select("SHOW TABLES") as $row) {
    $table = array_values((array) $row)[0];
    if (! in_array($table, $keep, true)) {
        $db->table($table)->delete();
        $cleared[] = $table;
    }
}
$db->statement("SET FOREIGN_KEY_CHECKS=1");
echo "dikosongkan: ".implode(", ", $cleared);
' 2>&1 | sed 's/\x1b\[[0-9;]*m//g' | tr -d '\r' | tail -2
  touch "$RESET_MARKER"
fi

# Akun & data demo untuk uji coba. Dijalankan sekali saja; penanda disimpan
# di volume persisten supaya tidak menumpuk data setiap deploy.
SEED_MARKER=/var/www/html/storage/app/.demo-seeded
if [ ! -f "$SEED_MARKER" ] && [ "${LKPS_SEED_DEMO:-1}" = "1" ]; then
  echo "[entrypoint] menyiapkan akun & data demo (kata sandi: password)"
  if php artisan db:seed --force --no-interaction; then
    touch "$SEED_MARKER"
    echo "[entrypoint] akun & data demo siap"
  else
    echo "[entrypoint] seeding demo gagal, akan dicoba lagi saat start berikutnya"
  fi
fi

# Migrasi awal membuat akun superadmin@admin.com tanpa kolom role dan
# is_super_admin, sehingga akun itu tidak bisa membuka dashboard staf.
# Pulihkan sekali saja (aman dijalankan berulang).
ADMIN_FIX=$(php artisan tinker --execute='
$email = getenv("LKPS_ADMIN_EMAIL") ?: "superadmin@admin.com";
$u = \App\Models\User::where("email", $email)->first();
if ($u && ! $u->is_super_admin) {
    $u->role = "staf";
    $u->is_super_admin = true;
    $u->save();
    echo "peran superadmin dipulihkan untuk ".$email;
} else {
    echo "akun superadmin sudah benar";
}
' 2>/dev/null | sed 's/\x1b\[[0-9;]*m//g' | tr -d '\r' | tail -1 || true)
echo "[entrypoint] ${ADMIN_FIX:-cek akun superadmin dilewati}"

php artisan config:cache >/dev/null 2>&1 || true

if apache2ctl configtest 2>&1 | grep -q "Syntax OK"; then
  echo "[entrypoint] Apache berjalan di port ${PORT}"
  exec apache2-foreground
else
  # Jaring pengaman terakhir: kalau konfigurasi Apache tetap tidak valid,
  # aplikasi tetap hidup lewat server bawaan PHP agar situs tidak ikut mati.
  echo "[entrypoint] PERINGATAN: konfigurasi Apache tidak valid, memakai server bawaan PHP"
  apache2ctl configtest 2>&1 | tail -10 || true
  export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
  exec php artisan serve --host=0.0.0.0 --port="${PORT}" --no-reload
fi
