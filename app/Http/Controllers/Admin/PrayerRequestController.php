<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrayerRequest;

class PrayerRequestController extends Controller
{
    public function index()
    {
        $requests = PrayerRequest::orderBy('created_at', 'desc')->get();
        return view('admin.prayer-request.index', compact('requests'));
    }

    public function create()
    {
        return view('admin.prayer-request.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:191',
            'contact' => 'nullable|string|max:191',
            'prayer_request' => 'required|string',
        ]);

        PrayerRequest::create($data);
        return redirect()->route('admin.prayer.request')->with('success', 'Prayer request created.');
    }

    public function show($id)
    {
        $req = PrayerRequest::findOrFail($id);
        return view('admin.prayer-request.show', compact('req'));
    }

    public function edit($id)
    {
        $req = PrayerRequest::findOrFail($id);
        return view('admin.prayer-request.edit', compact('req'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:191',
            'contact' => 'nullable|string|max:191',
            'prayer_request' => 'required|string',
            'is_enabled' => 'nullable|in:0,1',
        ]);

        $req = PrayerRequest::findOrFail($id);
        $req->update($data);
        return redirect()->route('admin.prayer.request')->with('success', 'Prayer request updated.');
    }

    public function destroy($id)
    {
        $req = PrayerRequest::findOrFail($id);
        $req->delete();
        return redirect()->route('admin.prayer.request')->with('success', 'Prayer request deleted.');
    }
}
