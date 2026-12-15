<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapaianKinerjaModel;
use App\Services\CapaianSheetImporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * CapaianCmsController
 * Backend controller CMS untuk mengunggah file sheet (.xlsx, .csv, .tsv)
 * atau menerima push JSON laporan capaian kinerja.
 * Siap dihubungkan ke route admin/CMS yang terlindungi autentikasi.
 */
class CapaianCmsController extends Controller
{
    public function __construct(
        private readonly CapaianSheetImporter $importer
    ) {
    }

    /**
     * Membaca file spreadsheet untuk pratinjau & filter sebelum disimpan ke database/JSON.
     */
    public function previewSheet(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sheet' => ['required', 'file', 'mimes:csv,txt,tsv,xlsx', 'max:5120'],
            'tipe' => ['nullable', 'in:bulanan,tahunan'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
            'periode_label' => ['nullable', 'string', 'max:120'],
        ]);

        $file = $request->file('sheet');
        $preview = $this->importer->previewFile($file->getRealPath(), [
            'extension' => strtolower($file->getClientOriginalExtension()),
            'tipe' => $validated['tipe'] ?? 'tahunan',
            'tahun' => (int) ($validated['tahun'] ?? date('Y')),
            'bulan' => (int) ($validated['bulan'] ?? 1),
            'periode_label' => $validated['periode_label'] ?? null,
        ]);

        return response()->json($preview, 200);
    }

    /**
     * Menyimpan hasil pratinjau yang sudah difilter/disetujui oleh admin.
     */
    public function commitSheet(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'report' => ['required', 'array'],
            'tipe' => ['nullable', 'in:bulanan,tahunan'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
        ]);

        $result = $this->importer->commitReport($validated['report'], [
            'tipe' => $validated['tipe'] ?? 'tahunan',
            'tahun' => (int) ($validated['tahun'] ?? date('Y')),
            'bulan' => (int) ($validated['bulan'] ?? 1),
        ]);

        if ($request->expectsJson()) {
            return response()->json($result, 200);
        }

        return redirect()
            ->route('admin.capaian-kinerja.index')
            ->with('status', sprintf(
                'Berhasil menyimpan %d kegiatan (%d peserta) ke %s [%s].',
                $result['total_kegiatan'],
                $result['total_peserta'],
                $result['tipe'],
                $result['key']
            ));
    }

    /**
     * Mengunggah file spreadsheet (.xlsx, .csv, .tsv) untuk diproses otomatis menjadi laporan.
     */
    public function importSheet(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'sheet' => ['required', 'file', 'mimes:csv,txt,tsv,xlsx', 'max:5120'],
            'tipe' => ['nullable', 'in:bulanan,tahunan'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
            'periode_label' => ['nullable', 'string', 'max:120'],
        ]);

        $file = $request->file('sheet');
        $result = $this->importer->importFile($file->getRealPath(), [
            'extension' => strtolower($file->getClientOriginalExtension()),
            'tipe' => $validated['tipe'] ?? 'tahunan',
            'tahun' => (int) ($validated['tahun'] ?? date('Y')),
            'bulan' => (int) ($validated['bulan'] ?? 1),
            'periode_label' => $validated['periode_label'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json($result, 200);
        }

        return redirect()
            ->route('admin.capaian-kinerja.index')
            ->with('status', sprintf(
                'Berhasil mengimpor %d kegiatan (%d peserta) dari file sheet ke %s [%s].',
                $result['total_kegiatan'],
                $result['total_peserta'],
                $result['tipe'],
                $result['key']
            ));
    }

    /**
     * Menerima push data JSON terstruktur dari CMS.
     */
    public function pushReport(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:bulanan,tahunan'],
            'key' => ['required', 'string', 'regex:/^(\d{4}|\d{4}-\d{2})$/'],
            'report' => ['required', 'array'],
        ]);

        $saved = CapaianKinerjaModel::pushReport(
            $validated['tipe'],
            $validated['key'],
            $validated['report']
        );

        return response()->json([
            'status' => $saved ? 'ok' : 'error',
            'tipe' => $validated['tipe'],
            'key' => $validated['key'],
        ], $saved ? 200 : 500);
    }
}
