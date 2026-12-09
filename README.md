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

# 3. Database — opsi A (disarankan): migrasi + seeder
mysql -u root -e "CREATE DATABASE sistem_lkps CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed

# 3. Database — opsi B: impor dump asli (data persis, kata sandi belum di-set)
# mysql -u root sistem_lkps < sistem_lkps.sql

# 4. Storage & jalankan
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` dengan kredensial MySQL lokal.

## Batas Unggah Berkas (php.ini)

Aplikasi menerima berkas bukti sampai 10 MB, tetapi PHP bawaannya sering hanya 2 MB.
Sesuaikan `php.ini` agar unggahan besar tidak gagal:

```
upload_max_filesize = 20M
post_max_size = 25M
max_execution_time = 120
```

Setelah mengubah, jalankan ulang server (Apache/Laragon/XAMPP atau `php artisan serve`).

## Akun Contoh

Semua akun di bawah dibuat oleh seeder dengan kata sandi **`password`**.

| Email | Role | Keterangan |
| --- | --- | --- |
| superadmin@admin.com | staf | super admin |
| staf@kampus.ac.id | staf | staf biasa |
| kaproditif@kampus.ac.id | kaprodi | Kaprodi Teknik Informatika |
| kaprodiSif@kampus.ac.id | kaprodi | Kaprodi SIF |
| dosen@kampus.ac.id | dosen | dosen dengan pengajuan terlengkap |
| rina.wijaya@kampus.ac.id | dosen | dosen tambahan |
| andi.pratama@kampus.ac.id | dosen | dosen tambahan |
| mahasiswa@kampus.ac.id | mahasiswa | punya pengajuan penelitian & PkM |
| nurul.fadhilah@kampus.ac.id | mahasiswa | pengajuan prestasi |
| rizky.ramadhan@kampus.ac.id | mahasiswa | pengajuan MBKM |

Catatan: aplikasi belum punya dashboard khusus mahasiswa, jadi login mahasiswa
diarahkan ke landing page (`/`).

Jika memakai **opsi B** (impor `sistem_lkps.sql`), kata sandi tidak ikut ter-import.
Set ulang lewat tinker:

```php
\App\Models\User::where('email','superadmin@admin.com')->update(['password' => bcrypt('password')]);
```

## Seeder (Data Contoh)

`php artisan migrate --seed` (atau `php artisan db:seed`) mengisi database dengan
data contoh yang siap dipakai untuk semua peran. Seeder bersifat idempoten, jadi
aman dijalankan berulang tanpa menggandakan data.

| Seeder | Isi |
| --- | --- |
| `ProdiSeeder` | 2 prodi (Teknik Informatika, SIF) |
| `UserSeeder` | 10 akun: staf, 2 kaprodi, 3 dosen, 3 mahasiswa |
| `StaffAssignmentSeeder` | 6 dosen DTPR + 3 tendik (Kelola Jabatan SDM) |
| `LecturerSubmissionSeeder` | 19 pengajuan dosen untuk 8 modul, status Approved / Pending / Need Revision |
| `KaprodiSubmissionSeeder` | 22 pengajuan kaprodi: seluruh sub tabel 2.A.1-2.A.3 & 2.B.1-2.B.6 untuk kedua prodi |
| `StudentSubmissionSeeder` | 4 pengajuan mahasiswa (Penelitian, PkM, Prestasi, MBKM) |

Menjalankan satu seeder saja:

```bash
php artisan db:seed --class=KaprodiSubmissionSeeder
```

Data `data_detail` pada pengajuan kaprodi memakai kunci yang dibaca landing page:
`mahasiswa_baru`, `mahasiswa_aktif`, `lulus` (2.A.3), `rata_rata_waktu_tunggu`
(2.B.4), serta `profesi_infokom`, `profesi_non_infokom`, `wirausaha` (2.B.5).

### Cek & reset kata sandi akun

Kalau ada akun yang tidak bisa login (misalnya database pernah diisi data lama
atau dump `sistem_lkps.sql`), periksa dulu status kata sandinya:

```bash
php artisan lkps:akun
```

Perintah ini menampilkan semua akun beserta peran dan status kata sandi `password`.
Untuk menyetel ulang semuanya sekaligus:

```bash
php artisan lkps:akun --reset
```

Setelah itu login memakai kata sandi `password`.

Berkas bukti yang dirujuk data contoh tidak disertakan di repositori, jadi tautan
unduhannya akan kosong sampai Anda mengunggah berkas sendiri.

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
