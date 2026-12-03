<?php

namespace App\Http\Controllers;

use App\Models\CapaianKinerjaModel;
use Illuminate\Http\Request;

class CapaianKinerjaController extends Controller
{
    public function index(Request $request)
    {
        $options = CapaianKinerjaModel::getDynamicOptions();

        $defaultTipe = $options['default_tipe'] ?? 'bulanan';
        $defaultTahun = $options['default_tahun'] ?? 2026;
        $defaultBulan = $options['default_bulan'] ?? '01';

        $tipe = $request->query('tipe', $defaultTipe);
        if (!in_array($tipe, ['bulanan', 'tahunan'])) {
            $tipe = $defaultTipe;
        }

        $tahunRaw = (int)$request->query('tahun', $defaultTahun);
        $tahun = ($tahunRaw >= 2000 && $tahunRaw <= 2100) ? $tahunRaw : (int)$defaultTahun;

        $bulanRaw = (int)$request->query('bulan', $defaultBulan);
        $bulan = ($bulanRaw >= 1 && $bulanRaw <= 12) ? sprintf('%02d', $bulanRaw) : sprintf('%02d', (int)$defaultBulan);

        $activeReport = CapaianKinerjaModel::getReportData($tipe, $tahun, $bulan);
        $bundle = CapaianKinerjaModel::getAllReportsBundle();

        return view('public.capaian-kinerja', [
            'title' => 'Sasaran Strategis & Capaian Kinerja – Balai K3 Medan',
            'activePage' => 'capaian-kinerja',
            'isHome' => false,
            'activeTipe' => $tipe,
            'activeTahun' => $tahun,
            'activeBulan' => $bulan,
            'options' => $options,
            'report' => $activeReport,
            'bundle' => $bundle
        ]);
    }
}
