<?php

namespace App\Http\Controllers;

use App\Models\HomeContentModel;
use App\Models\InstagramModel;

class HomeController extends Controller
{
    public function index()
    {
        $activities = InstagramModel::getLatestPosts(15);
        $profile = InstagramModel::getProfile();
        $homeContent = HomeContentModel::getData();

        return view('public.home', [
            'title' => 'Balai Keselamatan dan Kesehatan Kerja Medan – Kemnaker RI',
            'activePage' => 'home',
            'isHome' => true,
            'activities' => $activities,
            'igProfile' => $profile,
            'homeContent' => $homeContent,
        ]);
    }
}
