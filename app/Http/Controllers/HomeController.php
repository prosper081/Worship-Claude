<?php

namespace App\Http\Controllers;

use App\Models\PrayerRequest;

class HomeController extends Controller
{
    //function to show the home page
    public function index()
    {
        $prayerRequests = PrayerRequest::where('is_enabled', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('home', compact('prayerRequests'));
    }
}
