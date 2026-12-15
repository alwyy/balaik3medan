<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan seeder akun awal admin.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'Gagal menjalankan AdminSeeder: ADMIN_EMAIL dan ADMIN_PASSWORD harus disetel pada berkas .env sebelum menjalankan seeder ini.'
            );
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('ADMIN_EMAIL bukan alamat email yang valid.');
        }
        
        if (strlen($password) < 12) {
            throw new RuntimeException('ADMIN_PASSWORD minimal 12 karakter.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name ?: 'Administrator Balai K3 Medan',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        $this->command?->info("Akun admin dengan email [{$email}] berhasil disimpan.");
    }
}
