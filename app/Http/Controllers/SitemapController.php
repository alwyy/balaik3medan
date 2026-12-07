<?php

namespace App\Http\Controllers;

use App\Models\JenisLayananModel;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            url('/'),
            url('/tugas-fungsi'),
            url('/struktur'),
            url('/maklumat'),
            url('/standar'),
            url('/jadwal'),
            url('/jenis'),
            url('/galeri'),
            url('/capaian-kinerja'),
        ];

        $optionalRoutes = ['kontak'];
        foreach ($optionalRoutes as $name) {
            if (\Illuminate\Support\Facades\Route::has($name)) {
                $staticUrls[] = url('/' . $name);
            }
        }

        $serviceUrls = [];
        if (\Illuminate\Support\Facades\Route::has('jenis.show')) {
            foreach (JenisLayananModel::getServices() as $srv) {
                $slug = $srv['slug'] ?? ($srv['id'] ?? '');
                if ($slug !== '') {
                    $serviceUrls[] = url('/jenis/' . rawurlencode($slug));
                }
            }
        }

        $allUrls = array_unique(array_merge($staticUrls, $serviceUrls));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($allUrls as $loc) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
