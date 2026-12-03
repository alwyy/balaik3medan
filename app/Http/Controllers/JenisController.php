<?php

namespace App\Http\Controllers;

use App\Models\JenisLayananModel;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function index(Request $request)
    {
        $meta = JenisLayananModel::getMeta();
        $categories = JenisLayananModel::getCategories();
        $validCategoryIds = array_column($categories, 'id');

        $requestedCategory = (string) $request->query('kategori', 'all');
        $activeCategory = in_array($requestedCategory, $validCategoryIds, true) ? $requestedCategory : 'all';

        $searchKeyword = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $services = JenisLayananModel::getServices($activeCategory, $searchKeyword);
        $allServices = JenisLayananModel::getServices();

        return view('public.jenis', [
            'title' => 'Jenis Layanan Pengujian & Pembinaan K3 – Balai K3 Medan',
            'activePage' => 'jenis',
            'isHome' => false,
            'meta' => $meta,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'searchKeyword' => $searchKeyword,
            'services' => $services,
            'allServices' => $allServices
        ]);
    }
}
