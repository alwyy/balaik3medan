<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CapaianCmsController;
use App\Http\Controllers\Admin\CapaianKinerjaController as AdminCapaianKinerjaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\JenisLayananController as AdminJenisLayananController;
use App\Http\Controllers\Admin\MaklumatStandarController as AdminMaklumatStandarController;
use App\Http\Controllers\Admin\StrukturController as AdminStrukturController;
use App\Http\Controllers\Admin\TugasFungsiController as AdminTugasFungsiController;
use App\Models\CapaianKinerjaModel;
use App\Models\HomeContentModel;
use App\Models\InstagramModel;
use App\Models\JenisLayananModel;
use App\Models\MaklumatContentModel;
use App\Models\StandarContentModel;
use App\Models\StrukturContentModel;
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
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1');
});

// Protected Admin Routes (hanya role admin)
Route::middleware(['auth', 'admin.role:admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', function () {
        $home = HomeContentModel::getData();
        $struktur = StrukturContentModel::getData();
        $maklumat = MaklumatContentModel::getData();
        $standar = StandarContentModel::getData();
        $services = JenisLayananModel::getServices();
        $posts = InstagramModel::getAllPosts();
        $capaian = CapaianKinerjaModel::getData();

        $bulananCount = count($capaian['laporan_bulanan'] ?? $capaian['bulanan'] ?? []);
        $tahunanCount = count($capaian['laporan_tahunan'] ?? $capaian['tahunan'] ?? []);

        $stats = [
            'slides' => count($home['hero']['slides'] ?? []),
            'personil' => count(StrukturContentModel::collectAllPersonnel($struktur)),
            'has_pdf' => !empty($maklumat['pdf_file']),
            'pasal' => count($standar['pasal_items'] ?? []),
            'layanan' => count($services),
            'galeri' => count($posts),
            'laporan_bulanan' => $bulananCount,
            'laporan_tahunan' => $tahunanCount,
            'laporan' => $bulananCount + $tahunanCount,
        ];

        return view('admin.dashboard', compact('stats'));
    })->name('dashboard');

    // Editor Beranda Utama (termasuk Profil & Visi Misi, Kontak & Wilayah)
    Route::get('/beranda', [AdminHomeController::class, 'edit'])->name('home.edit');
    Route::put('/beranda', [AdminHomeController::class, 'update'])->name('home.update');
    Route::post('/beranda/reset', [AdminHomeController::class, 'reset'])->name('home.reset');

    // Editor Tugas & Fungsi
    Route::get('/tugas-fungsi', [AdminTugasFungsiController::class, 'edit'])->name('tugas-fungsi.edit');
    Route::put('/tugas-fungsi', [AdminTugasFungsiController::class, 'update'])->name('tugas-fungsi.update');
    Route::post('/tugas-fungsi/reset', [AdminTugasFungsiController::class, 'reset'])->name('tugas-fungsi.reset');

    // Editor Struktur Organisasi
    Route::get('/struktur', [AdminStrukturController::class, 'edit'])->name('struktur.edit');
    Route::put('/struktur', [AdminStrukturController::class, 'update'])->name('struktur.update');
    Route::post('/struktur/reset', [AdminStrukturController::class, 'reset'])->name('struktur.reset');

    // Editor Maklumat & Standar Pelayanan
    Route::get('/maklumat-standar', [AdminMaklumatStandarController::class, 'edit'])->name('maklumat-standar.edit');
    Route::put('/maklumat-standar/maklumat', [AdminMaklumatStandarController::class, 'updateMaklumat'])->name('maklumat-standar.maklumat.update');
    Route::delete('/maklumat-standar/maklumat/pdf', [AdminMaklumatStandarController::class, 'deleteMaklumatPdf'])->name('maklumat-standar.maklumat.delete-pdf');
    Route::put('/maklumat-standar/standar', [AdminMaklumatStandarController::class, 'updateStandar'])->name('maklumat-standar.standar.update');
    Route::post('/maklumat-standar/reset', [AdminMaklumatStandarController::class, 'reset'])->name('maklumat-standar.reset');

    // Editor Jam Pelayanan
    Route::get('/jadwal', [AdminJadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal', [AdminJadwalController::class, 'update'])->name('jadwal.update');
    Route::post('/jadwal/reset', [AdminJadwalController::class, 'reset'])->name('jadwal.reset');

    // Editor Jenis Layanan K3
    Route::get('/jenis-layanan', [AdminJenisLayananController::class, 'index'])->name('jenis-layanan.index');
    Route::put('/jenis-layanan/meta', [AdminJenisLayananController::class, 'updateMeta'])->name('jenis-layanan.meta.update');
    Route::get('/jenis-layanan/tambah', [AdminJenisLayananController::class, 'create'])->name('jenis-layanan.create');
    Route::post('/jenis-layanan', [AdminJenisLayananController::class, 'store'])->name('jenis-layanan.store');
    Route::get('/jenis-layanan/{id}/edit', [AdminJenisLayananController::class, 'edit'])->name('jenis-layanan.edit');
    Route::put('/jenis-layanan/{id}', [AdminJenisLayananController::class, 'update'])->name('jenis-layanan.update');
    Route::delete('/jenis-layanan/{id}', [AdminJenisLayananController::class, 'destroy'])->name('jenis-layanan.destroy');

    // Editor Galeri Kegiatan & Aktivitas IG
    Route::get('/galeri', [AdminGaleriController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/tambah', [AdminGaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [AdminGaleriController::class, 'store'])->name('galeri.store');
    Route::get('/galeri/{id}/edit', [AdminGaleriController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{id}', [AdminGaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{id}', [AdminGaleriController::class, 'destroy'])->name('galeri.destroy');

    // Editor Capaian Kinerja
    Route::get('/capaian-kinerja', [AdminCapaianKinerjaController::class, 'index'])->name('capaian-kinerja.index');
    Route::post('/capaian-kinerja/preview-sheet', [CapaianCmsController::class, 'previewSheet'])->name('capaian-kinerja.preview-sheet');
    Route::post('/capaian-kinerja/commit-sheet', [CapaianCmsController::class, 'commitSheet'])->name('capaian-kinerja.commit-sheet');
    Route::post('/capaian-kinerja/import-sheet', [CapaianCmsController::class, 'importSheet'])->name('capaian-kinerja.import-sheet');
    Route::put('/capaian-kinerja/meta', [AdminCapaianKinerjaController::class, 'updateMeta'])->name('capaian-kinerja.meta.update');
    Route::get('/capaian-kinerja/tambah', [AdminCapaianKinerjaController::class, 'create'])->name('capaian-kinerja.create');
    Route::post('/capaian-kinerja', [AdminCapaianKinerjaController::class, 'store'])->name('capaian-kinerja.store');
    Route::get('/capaian-kinerja/{tipe}/{key}/edit', [AdminCapaianKinerjaController::class, 'edit'])->name('capaian-kinerja.edit');
    Route::put('/capaian-kinerja/{tipe}/{key}', [AdminCapaianKinerjaController::class, 'update'])->name('capaian-kinerja.update');
    Route::delete('/capaian-kinerja/{tipe}/{key}', [AdminCapaianKinerjaController::class, 'destroy'])->name('capaian-kinerja.destroy');
});
