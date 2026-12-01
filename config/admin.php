<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Panel Path Prefix
    |--------------------------------------------------------------------------
    |
    | Prefix URI untuk seluruh route CMS admin. Nilai default adalah 'panel-k3'.
    | Dapat diubah melalui variabel lingkungan ADMIN_PATH.
    |
    */
    'prefix' => env('ADMIN_PATH') ?: 'panel-k3',
];
