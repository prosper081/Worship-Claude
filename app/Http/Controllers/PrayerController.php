<?php

namespace App\Http\Controllers;

use App\Models\PrayerRequest;
use Illuminate\Http\Request;

class PrayerController extends Controller
{
    public function index()
    {
        $prayerRequests = PrayerRequest::where('is_enabled', true)
                                        ->orderBy('created_at', 'desc')
                                        ->get();
        return view('home', compact('prayerRequests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prayer_request' => 'required|string|min:3',
            'name' => 'nullable|string|max:100',
            'contact' => 'nullable|string|max:100',
        ]);

        PrayerRequest::create([
            'name' => $request->name ?: 'Anonymous',
            'contact' => $request->contact,
            'prayer_request' => $request->prayer_request,
            'is_enabled' => true, // or false if you want admin approval
        ]);

        return back()->with('success', 'Prayer request submitted. God bless you!');
    }
}