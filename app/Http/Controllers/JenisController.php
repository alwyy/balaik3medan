<?php

namespace App\Http\Controllers;

use App\Models\JenisLayananModel;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function index(Request $request)
    {
        $meta = JenisLayananModel::getMeta();
        $mainCategories = JenisLayananModel::getMainCategories();
        $categories = JenisLayananModel::getCategories();
        $validMainIds = array_column($mainCategories, 'id');
        $validCategoryIds = array_column($categories, 'id');

        $requestedMain = (string) $request->query('kelompok', 'all');
        $activeMainCategory = in_array($requestedMain, $validMainIds, true) ? $requestedMain : 'all';

        $requestedCategory = (string) $request->query('kategori', 'all');
        $activeCategory = in_array($requestedCategory, $validCategoryIds, true) ? $requestedCategory : 'all';

        $searchKeyword = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $onlyKan = $request->boolean('kan');

        $services = JenisLayananModel::getServices($activeCategory, $searchKeyword, $onlyKan, $activeMainCategory);
        $allServices = JenisLayananModel::getServices();

        return view('public.jenis', [
            'title' => 'Jenis Layanan Pengujian & Pembinaan K3 – Balai K3 Medan',
            'metaDescription' => 'Katalog resmi jenis layanan K3 terkelompok berdasarkan Lingkungan Kerja, Kesehatan Pekerja, Lingkungan Hidup, dan Pembinaan K3 Balai K3 Medan.',
            'activePage' => 'jenis',
            'isHome' => false,
            'meta' => $meta,
            'mainCategories' => $mainCategories,
            'activeMainCategory' => $activeMainCategory,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'searchKeyword' => $searchKeyword,
            'onlyKan' => $onlyKan,
            'services' => $services,
            'allServices' => $allServices,
            'externalEnabled' => (bool) config('layanan.external.enabled', false),
            'externalTargets' => config('layanan.external.targets', []),
            'fallbackEmail' => (string) config('layanan.external.fallback_email', 'tu.balaik3medan@kemnaker.go.id'),
            'gdriveTemplateUrl' => (string) config('layanan.templates.surat_permohonan_gdrive_url', ''),
            'kanStatus' => JenisLayananModel::getKanAccreditationStatus(),
            'accreditedParamCount' => JenisLayananModel::countAccreditedParameters(),
        ]);
    }

    public function show(string $slug)
    {
        $service = JenisLayananModel::getServiceBySlug($slug);
        if ($service === null) {
            abort(404);
        }

        $categories = JenisLayananModel::getCategories();
        $categoryMap = [];
        foreach ($categories as $cat) {
            if (!empty($cat['id'])) {
                $categoryMap[$cat['id']] = $cat;
            }
        }

        $kategoriId = (string) ($service['kategori'] ?? '');
        $categoryInfo = $categoryMap[$kategoriId] ?? ['id' => $kategoriId, 'nama' => ucfirst(str_replace('-', ' ', $kategoriId))];
        $relatedServices = JenisLayananModel::getRelatedServices($kategoriId, (string) $service['slug'], 3);

        $targetKey = (string) ($service['action']['target_key'] ?? ($service['alur'] ?? 'pengujian'));
        $targets = (array) config('layanan.external.targets', []);
        $targetConfig = $targets[$targetKey] ?? [];
        $targetUrl = trim((string) ($targetConfig['url'] ?? ''));
        $externalEnabled = (bool) config('layanan.external.enabled', false) && $targetUrl !== '';

        return view('public.jenis-detail', [
            'title' => ($service['nama'] ?? 'Detail Layanan') . ' – Balai K3 Medan',
            'metaDescription' => mb_substr(strip_tags((string) ($service['deskripsi'] ?? $service['nama'] ?? 'Detail layanan pengujian dan pembinaan K3 Balai K3 Medan.')), 0, 155),
            'activePage' => 'jenis',
            'isHome' => false,
            'service' => $service,
            'categoryInfo' => $categoryInfo,
            'relatedServices' => $relatedServices,
            'externalEnabled' => $externalEnabled,
            'targetConfig' => $targetConfig,
            'kanStatus' => JenisLayananModel::getKanAccreditationStatus(),
        ]);
    }
}
