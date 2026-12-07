<?php

namespace App\Http\Controllers;

use App\Models\JenisLayananModel;

class KontakController extends Controller
{
    public function index()
    {
        $contact = config('layanan.contact', []);
        $kanStatus = JenisLayananModel::getKanAccreditationStatus();

        return view('public.kontak', [
            'title' => 'Kontak & Lokasi – Balai Keselamatan dan Kesehatan Kerja Medan',
            'metaDescription' => 'Alamat resmi, kontak email, media sosial, peta lokasi, dan status akreditasi laboratorium KAN LP-812-IDN Balai K3 Medan.',
            'activePage' => 'kontak',
            'isHome' => false,
            'contact' => $contact,
            'kanStatus' => $kanStatus,
        ]);
    }
}
