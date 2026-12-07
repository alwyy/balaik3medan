<?php

namespace App\Http\Controllers;

use App\Models\StrukturModel;

class StrukturController extends Controller
{
    public function index()
    {
        $struktur = StrukturModel::getData();
        $rekap = StrukturModel::getRekapitulasi($struktur);

        return view('public.struktur', [
            'title' => 'Struktur Organisasi – Balai Keselamatan dan Kesehatan Kerja Medan',
            'metaDescription' => 'Susunan organisasi dan rekapitulasi kepegawaian Balai Keselamatan dan Kesehatan Kerja Medan berdasarkan Permenaker RI No. 1 Tahun 2022.',
            'activePage' => 'struktur',
            'isHome' => false,
            'struktur' => $struktur,
            'rekap' => $rekap,
        ]);
    }
}
