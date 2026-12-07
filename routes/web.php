<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\CapaianKinerjaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\MaklumatController;
use App\Http\Controllers\StandarController;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\TugasFungsiController;
use App\Http\Controllers\SitemapController;

// Sitemap XML Dinamis
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Rute Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/capaian-kinerja', [CapaianKinerjaController::class, 'index'])->name('capaian-kinerja');
Route::get('/capaian', [CapaianKinerjaController::class, 'index']);
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal');
Route::get('/jenis', [JenisController::class, 'index'])->name('jenis');
Route::get('/jenis/{slug}/ajukan', [\App\Http\Controllers\ActionLayananController::class, 'ajukan'])->name('jenis.ajukan');
Route::get('/jenis/{slug}', [JenisController::class, 'show'])->name('jenis.show');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
Route::get('/maklumat', [MaklumatController::class, 'index'])->name('maklumat');
Route::get('/standar', [StandarController::class, 'index'])->name('standar');
Route::get('/struktur', [StrukturController::class, 'index'])->name('struktur');
Route::get('/tugas-fungsi', [TugasFungsiController::class, 'index'])->name('tugas-fungsi');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// Redirect otomatis file legacy .php ke Clean URL menggunakan allowlist eksplisit
Route::get('/{page}.php', function (string $page) {
    $legacyMap = [
        'index' => '/',
        'home' => '/',
        'galeri' => '/galeri',
        'capaian-kinerja' => '/capaian-kinerja',
        'capaian' => '/capaian',
        'jadwal' => '/jadwal',
        'jenis' => '/jenis',
        'layanan' => '/layanan',
        'maklumat' => '/maklumat',
        'standar' => '/standar',
        'struktur' => '/struktur',
        'tugas-fungsi' => '/tugas-fungsi',
        'kontak' => '/kontak',
    ];

    $key = strtolower($page);
    if (!array_key_exists($key, $legacyMap)) {
        abort(404);
    }

    return redirect($legacyMap[$key], 301);
});
