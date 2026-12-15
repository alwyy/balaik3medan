<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Sengaja tidak membuat akun apa pun.
     * Akun admin pertama dibuat lewat: php artisan db:seed --class=AdminSeeder
     * (kredensial diambil dari .env, tidak pernah ditulis di kode).
     */
    public function run(): void
    {
        //
    }
}