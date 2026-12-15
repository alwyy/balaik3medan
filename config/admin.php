<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Panel Path Prefix
    |--------------------------------------------------------------------------
    |
    | Prefix URI untuk seluruh route CMS admin. Nilai default adalah 'admin-balaik3medan'.
    | Dapat diubah melalui variabel lingkungan ADMIN_PATH.
    |
    */
    'prefix' => env('ADMIN_PATH') ?: 'admin-balaik3medan',
];
