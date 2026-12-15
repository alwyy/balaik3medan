<?php

namespace App\Http\Controllers;

use App\Models\HomeContentModel;
use App\Models\InstagramModel;
use App\Models\JenisLayananModel;

class HomeController extends Controller
{
    public function index()
    {
        $activities = InstagramModel::getLatestPosts(15);
        $profile = InstagramModel::getProfile();
        $kanStatus = JenisLayananModel::getKanAccreditationStatus();
        $contact = config('layanan.contact', []);
        $homeContent = HomeContentModel::getData();

        return view('public.home', [
            'title' => 'Balai Keselamatan dan Kesehatan Kerja Medan – Kemnaker RI',
            'metaDescription' => 'Website Resmi Balai Keselamatan dan Kesehatan Kerja (K3) Medan, Kementerian Ketenagakerjaan RI. Layanan pengujian dan pembinaan K3 resmi.',
            'activePage' => 'home',
            'isHome' => true,
            'activities' => $activities,
            'igProfile' => $profile,
            'kanStatus' => $kanStatus,
            'contact' => $contact,
            'homeContent' => $homeContent,
        ]);
    }
}
