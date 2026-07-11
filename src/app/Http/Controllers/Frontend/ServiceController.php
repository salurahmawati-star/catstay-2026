<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\WebsiteSetting;

class ServiceController extends Controller
{
    public function show(Service $service)
    {
        return view('frontend.service-detail', [
            'websiteSetting' => WebsiteSetting::first(),
            'service' => $service,
        ]);
    }
}