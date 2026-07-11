<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\WebsiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        return view('frontend.home', [
            'websiteSetting' => WebsiteSetting::first(),
            'services' => Service::with('category')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }
}