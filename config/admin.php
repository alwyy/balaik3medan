<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Panel Path Prefix
    |--------------------------------------------------------------------------
    |
    | Prefix URI untuk seluruh route CMS admin. Nilai default adalah 'panel-k3'
    | agar tidak mengulang nama domain dan tidak menggunakan path umum '/admin'.
    | Untuk keamanan produksi, ubah ke slug rahasia melalui ADMIN_PATH di .env.
    |
    */
    'prefix' => trim((string) env('ADMIN_PATH', ''), '/') ?: 'panel-k3',
];
