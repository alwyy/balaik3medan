<?php

namespace App\Http\Controllers;

use App\Models\TugasFungsiModel;

class TugasFungsiController extends Controller
{
    public function index()
    {
        $data = TugasFungsiModel::getData();

        return view('public.tugas-fungsi', [
            'title' => 'Tugas dan Fungsi – Balai Keselamatan dan Kesehatan Kerja Medan',
            'metaDescription' => 'Tugas pokok dan 8 fungsi Balai K3 Medan berdasarkan Permenaker RI No. 1 Tahun 2022 tentang Organisasi dan Tata Kerja UPT Kemnaker.',
            'activePage' => 'tugas-fungsi',
            'isHome' => false,
            'tugasFungsi' => $data,
        ]);
    }
}
