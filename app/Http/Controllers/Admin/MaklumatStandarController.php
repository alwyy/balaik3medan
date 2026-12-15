<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaklumatContentModel;
use App\Models\StandarContentModel;
use App\Support\JsonContentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaklumatStandarController extends Controller
{
    public function edit(Request $request): View
    {
        $tab = $request->old('active_tab', session('active_tab', $request->query('tab', 'maklumat')));
        if (!in_array($tab, ['maklumat', 'standar'], true)) {
            $tab = 'maklumat';
        }

        return view('admin.maklumat-standar.edit', [
            'title' => 'Edit Maklumat & Standar Pelayanan - CMS Balai K3 Medan',
            'maklumat' => MaklumatContentModel::getData(),
            'standar' => StandarContentModel::getData(),
            'activeTab' => $tab,
        ]);
    }

    public function updateMaklumat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:400'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'pdf_file.mimes' => 'File Maklumat harus berformat PDF (.pdf).',
            'pdf_file.max' => 'Ukuran file PDF maksimal 10 MB.',
        ]);

        $current = MaklumatContentModel::getData();
        $pdfPath = $current['pdf_file'] ?? '';

        if ($request->hasFile('pdf_file')) {
            $newPdfPath = JsonContentStore::storeUploadedFile($request->file('pdf_file'), 'maklumat', $pdfPath);
            if ($newPdfPath !== $pdfPath && $pdfPath !== '') {
                JsonContentStore::deleteUploadedFile($pdfPath);
            }
            $pdfPath = $newPdfPath;
        }

        MaklumatContentModel::saveData(array_merge($current, [
            'title' => trim($validated['title']),
            'description' => trim((string) ($validated['description'] ?? '')),
            'pdf_file' => $pdfPath,
        ]));

        return redirect()
            ->route('admin.maklumat-standar.edit')
            ->with('status', 'Dokumen Maklumat Pelayanan berhasil diperbarui.')
            ->with('active_tab', 'maklumat');
    }

    public function deleteMaklumatPdf(): RedirectResponse
    {
        $current = MaklumatContentModel::getData();
        $oldPdf = $current['pdf_file'] ?? '';

        if ($oldPdf !== '') {
            JsonContentStore::deleteUploadedFile($oldPdf);
        }

        MaklumatContentModel::saveData(array_merge($current, [
            'pdf_file' => '',
        ]));

        return redirect()
            ->route('admin.maklumat-standar.edit')
            ->with('status', 'File PDF Maklumat Pelayanan berhasil dihapus.')
            ->with('active_tab', 'maklumat');
    }

    public function updateStandar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'header.title' => ['required', 'string', 'max:180'],
            'header.subtitle' => ['required', 'string', 'max:500'],
            'highlights' => ['required', 'array', 'size:4'],
            'highlights.*.title' => ['required', 'string', 'max:100'],
            'highlights.*.desc' => ['required', 'string', 'max:160'],
            'featured_banner.title' => ['required', 'string', 'max:200'],
            'featured_banner.description' => ['required', 'string', 'max:600'],
            'featured_banner.button_text' => ['required', 'string', 'max:80'],
            'pasal_items' => ['required', 'array', 'min:1'],
            'pasal_items.*.category' => ['required', 'string', 'in:umum,vokasi,kesempatan,k3,tatakerja,penutup'],
            'pasal_items.*.keywords' => ['nullable', 'string', 'max:300'],
            'pasal_items.*.badge' => ['required', 'string', 'max:60'],
            'pasal_items.*.category_tag' => ['required', 'string', 'max:80'],
            'pasal_items.*.title' => ['required', 'string', 'max:180'],
            'pasal_items.*.desc' => ['required', 'string', 'max:700'],
            'download_card.title' => ['required', 'string', 'max:180'],
            'download_card.description' => ['required', 'string', 'max:500'],
            'download_card.button_text' => ['required', 'string', 'max:80'],
            'download_card.button_url' => ['required', 'url', 'max:400'],
        ]);

        $pasalItems = [];
        foreach ($validated['pasal_items'] as $item) {
            $pasalItems[] = [
                'category' => $item['category'],
                'keywords' => trim((string) ($item['keywords'] ?? '')),
                'badge' => trim($item['badge']),
                'category_tag' => trim($item['category_tag']),
                'title' => trim($item['title']),
                'desc' => trim($item['desc']),
                'is_k3' => $item['category'] === 'k3',
            ];
        }

        StandarContentModel::saveData([
            'header' => [
                'title' => trim($validated['header']['title']),
                'subtitle' => trim($validated['header']['subtitle']),
            ],
            'highlights' => array_map(fn ($hl) => [
                'title' => trim($hl['title']),
                'desc' => trim($hl['desc']),
            ], $validated['highlights']),
            'featured_banner' => [
                'title' => trim($validated['featured_banner']['title']),
                'description' => trim($validated['featured_banner']['description']),
                'button_text' => trim($validated['featured_banner']['button_text']),
            ],
            'pasal_items' => $pasalItems,
            'download_card' => [
                'title' => trim($validated['download_card']['title']),
                'description' => trim($validated['download_card']['description']),
                'button_text' => trim($validated['download_card']['button_text']),
                'button_url' => trim($validated['download_card']['button_url']),
            ],
        ]);

        return redirect()
            ->route('admin.maklumat-standar.edit')
            ->with('status', 'Standar Pelayanan berhasil diperbarui.')
            ->with('active_tab', 'standar');
    }

    public function reset(Request $request): RedirectResponse
    {
        $target = $request->input('target', 'maklumat');
        if ($target === 'standar') {
            StandarContentModel::resetToDefaults();
            return redirect()->route('admin.maklumat-standar.edit')
                ->with('status', 'Standar Pelayanan dikembalikan ke bawaan.')
                ->with('active_tab', 'standar');
        }

        $current = MaklumatContentModel::getData();
        JsonContentStore::deleteUploadedFile($current['pdf_file'] ?? '');

        MaklumatContentModel::resetToDefaults();
        return redirect()->route('admin.maklumat-standar.edit')
            ->with('status', 'Maklumat Pelayanan dikembalikan ke bawaan.')
            ->with('active_tab', 'maklumat');
    }
}
