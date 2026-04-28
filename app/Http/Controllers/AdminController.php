<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Report;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'approved' => Report::where('status', 'approved')->count(),
            'rejected' => Report::where('status', 'rejected')->count(),
        ];
        
        $recent_reports = Report::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $reports_by_type = Report::selectRaw('damage_type, count(*) as count')
            ->groupBy('damage_type')
            ->pluck('count', 'damage_type')
            ->toArray();

        return view('admin.dashboard', compact('stats', 'recent_reports', 'reports_by_type'));
    }

    public function indexReports(Request $request)
    {
        $query = Report::with('user')->orderBy('created_at', 'desc');

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(10);
        return view('admin.reports.index', compact('reports'));
    }

    public function approve($id)
    {
        $report = Report::findOrFail($id);
        $report->update(['status' => 'approved']);
        return back()->with('success', 'Laporan berhasil disetujui.');
    }

    public function reject($id)
    {
        $report = Report::findOrFail($id);
        $report->update(['status' => 'rejected']);
        return back()->with('success', 'Laporan berhasil ditolak.');
    }
}
