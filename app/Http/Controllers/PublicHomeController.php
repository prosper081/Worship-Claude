<?php

namespace App\Http\Controllers;

use App\Models\PrayerRequest; // Change to your actual model name

class PublicHomeController extends Controller
{
    public function index()
    {
        $prayerRequests = PrayerRequest::where('is_enabled', 1)
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('home', compact('prayerRequests'));
    }
}
