<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        return app(JenisController::class)->index($request);
    }
}
