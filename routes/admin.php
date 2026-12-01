<?php

use App\Http\Controllers\Admin\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CMS Admin Routes
|--------------------------------------------------------------------------
| Seluruh route CMS admin memiliki prefix yang ditentukan di config('admin.prefix')
| dan route name berprefix 'admin.'. Hanya ada satu peran: admin.
*/

// Guest Routes (Autentikasi)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected Admin Routes (hanya role admin)
Route::middleware(['auth', 'admin.role:admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});