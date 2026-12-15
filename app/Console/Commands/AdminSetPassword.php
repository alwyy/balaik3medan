<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AdminSetPassword extends Command
{
    protected $signature = 'admin:set-password {email}';

    protected $description = 'Atur ulang password akun admin (input tersembunyi, tidak lewat .env)';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Akun tidak ditemukan.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password baru (minimal 12 karakter)');
        $confirm = (string) $this->secret('Ulangi password');

        if ($password !== $confirm) {
            $this->error('Konfirmasi tidak sama.');

            return self::FAILURE;
        }

        if (strlen($password) < 12) {
            $this->error('Password minimal 12 karakter.');

            return self::FAILURE;
        }

        $user->update(['password' => $password]);

        $this->info('Password berhasil diperbarui.');

        return self::SUCCESS;
    }
}