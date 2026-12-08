# Sistem LKPS

Aplikasi web untuk pengelolaan **Laporan Kinerja Program Studi (LKPS)** berbasis **Laravel 12** (PHP 8.2+) dengan MySQL/MariaDB, Vite, dan Tailwind CSS 4.

## Peran Pengguna

| Role | Akses |
| --- | --- |
| `staf` | Verifikasi pengajuan, kelola jabatan, kelola mahasiswa, kelola prodi & akun kaprodi, ekspor dokumen |
| `kaprodi` | Pengajuan prodi, kelola & periksa data dosen, mahasiswa, dan akun staf |
| `dosen` | Mengisi dan mengirim pengajuan (DTPR) |

Halaman publik (`/`) menampilkan landing page dinamis, login di `/login`.

## Struktur Utama

```
app/Http/Controllers   AuthController, DosenController, KaprodiController, StafController, PublicController
app/Models             User, Prodi, LecturerSubmission, KaprodiSubmission, StaffAssignment
database/migrations    Skema tabel (users, prodis, submissions, staff_assignments, dst.)
resources/views        Blade views per peran
routes/web.php         Semua rute aplikasi
sistem_lkps.sql        Dump database contoh (skema + data awal)
```

## Menjalankan di Lokal

Kebutuhan: PHP 8.2+ dengan ekstensi `mbstring`, `xml`, `curl`, `zip`, `mysql`, `gd`, `intl`; Composer; Node.js 20+; MySQL/MariaDB.

```bash
# 1. Dependensi
composer install
npm install
npm run build

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database
mysql -u root -e "CREATE DATABASE sistem_lkps CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root sistem_lkps < sistem_lkps.sql
# atau, jika memakai migration + seeder:
# php artisan migrate --seed

# 4. Storage & jalankan
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` dengan kredensial MySQL lokal.

## Akun Contoh (dari dump `sistem_lkps.sql`)

| Email | Role |
| --- | --- |
| superadmin@admin.com | staf (super admin) |
| staf@kampus.ac.id | staf |
| kaproditif@kampus.ac.id | kaprodi |
| kaprodiSif@kampus.ac.id | kaprodi |
| dosen@kampus.ac.id | dosen |

Kata sandi tidak disertakan di repositori. Untuk uji lokal, set ulang lewat `php artisan tinker`:

```php
\App\Models\User::where('email','superadmin@admin.com')->update(['password' => bcrypt('password')]);
```

## Perbaikan Terakhir (8 Desember 2026)

Perbaikan berikut tidak mengubah tampilan antarmuka:

- **Kontrol akses per peran** (`role` middleware): dosen, kaprodi, dan staf tidak bisa lagi membuka dashboard peran lain (HTTP 403).
- **Verifikasi pengajuan** kini menerima `tipe=dosen` dan `tipe=kaprodi`, dengan status tersimpan pada kolom `status_verifikasi`.
- **10 route yang sebelumnya menunjuk method tidak ada** kini berfungsi: ubah/hapus pengajuan kaprodi, kelola akun dosen & mahasiswa oleh kaprodi, kelola akun mahasiswa oleh staf, dan verifikasi pengajuan mahasiswa.
- **`/staf/export-dokumen`** menghasilkan berkas PDF, XLSX, dan DOCX yang benar-benar valid (sebelumnya teks polos dengan ekstensi dokumen). Mendukung `sumber=mahasiswa|dosen|kaprodi`.
- **Landing page murni dari database**: angka contoh (110/128/145 mahasiswa, 76/14/10 bidang kerja, 2.8 bulan masa tunggu, 145.5 & 68 juta pendanaan, 78% capaian, 24 dosen, 8 tendik, 14.5 SKS) dihapus.
- **Kolom tahun** pada rekap dosen memakai `tahun_periode`, dan `judul_data` pengajuan kaprodi terisi otomatis.
- **Migrasi baru** menyelaraskan skema `kaprodi_submissions` (menambah `judul_data` & `status_verifikasi` bila belum ada) sehingga hasil `php artisan migrate` konsisten dengan dump lama.
- **Model `StudentSubmission`** ditambahkan sehingga `php artisan migrate --seed` berjalan (sebelumnya gagal karena model belum ada).
- **Target capaian dokumen dosen** dihitung dari jumlah modul × jumlah dosen, bukan asumsi 5 berkas per modul.

Catatan: tombol aksi verifikasi serta tab "Kelola Jabatan SDM" dan "Kelola Mahasiswa" belum ditambahkan pada antarmuka karena tampilan harus tetap sama. Endpoint backend-nya sudah siap dipakai.
