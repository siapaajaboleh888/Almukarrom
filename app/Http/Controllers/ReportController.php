<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('user')->where('status', 'approved')->get();
        return view('welcome', compact('reports'));
    }

    public function create()
    {
        return view('report.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'required|string',
            'damage_type' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = $request->file('photo')->store('reports', 'public');

        Report::create([
            'user_id' => auth()->id(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'description' => $request->description,
            'damage_type' => $request->damage_type,
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('home')->with('success', 'Laporan berhasil dikirim dan menunggu persetujuan admin.');
    }
}
