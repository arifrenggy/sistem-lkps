<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CekAkun extends Command
{
    protected $signature = 'lkps:akun {--reset : Set ulang kata sandi semua akun menjadi "password"}';

    protected $description = 'Tampilkan daftar akun login beserta status kata sandinya';

    public function handle(): int
    {
        $users = User::orderBy('id')->get();

        if ($users->isEmpty()) {
            $this->error('Tabel users masih kosong. Jalankan dulu: php artisan migrate --seed');

            return self::FAILURE;
        }

        $this->table(
            ['Email', 'Peran', 'Super admin', 'Kata sandi "password"'],
            $users->map(fn (User $user) => [
                $user->email,
                $user->role,
                $user->is_super_admin ? 'ya' : 'tidak',
                Hash::check('password', (string) $user->password) ? 'cocok' : 'TIDAK cocok',
            ])->all()
        );

        if ($this->option('reset')) {
            foreach ($users as $user) {
                $user->forceFill(['password' => 'password'])->save();
            }

            $this->info("Kata sandi {$users->count()} akun sudah di-set ulang menjadi: password");

            return self::SUCCESS;
        }

        $this->line('Kalau ada akun yang "TIDAK cocok", jalankan: php artisan lkps:akun --reset');

        return self::SUCCESS;
    }
}
