<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // 1. Beranda Feed + Search & Filter
    public function index(Request $request)
    {
        $query = Report::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('item_name', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%')
                  ->orWhere('report_code', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        if ($request->filled('type') && $request->type !== 'Semua') {
            $query->where('type', $request->type);
        }

        if ($request->filled('date')) {
            $query->whereDate('incident_date', $request->date);
        }

        $reports = $query->latest()->get();

        $stats = [
            'total'   => Report::count(),
            'selesai' => Report::where('status', 'Selesai')->count(),
            'diproses'=> Report::where('status', 'Diproses')->count(),
        ];

        return view('reports.index', compact('reports', 'stats'));
    }

    // 2. Tampilkan Form 4-Step Wizard
    public function create(Request $request)
    {
        $defaultType = $request->get('type', 'hilang');
        $nextId = (Report::max('id') ?? 0) + 1;
        $previewCode = 'CRN-' . date('Y') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return view('reports.create', compact('defaultType', 'previewCode'));
    }

    // 3. Simpan Laporan Baru + Upload Foto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'            => 'required|in:hilang,temuan',
            'category'        => 'required|string',
            'item_name'       => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'location_detail' => 'nullable|string|max:255',
            'incident_date'   => 'required|date',
            'description'     => 'required|string',
            'reporter_name'   => 'required|string|max:255',
            'reporter_nim'    => 'nullable|string|max:50',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        $nextId = (Report::max('id') ?? 0) + 1;
        $reportCode = 'CRN-' . date('Y') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        Report::create([
            'report_code'     => $reportCode,
            'type'            => $validated['type'],
            'category'        => $validated['category'],
            'item_name'       => $validated['item_name'],
            'location'        => $validated['location'],
            'location_detail' => $validated['location_detail'] ?? null,
            'incident_date'   => $validated['incident_date'],
            'description'     => $validated['description'],
            'reporter_name'   => $validated['reporter_name'],
            'reporter_nim'    => $validated['reporter_nim'] ?? null,
            'photo_path'      => $photoPath,
            'status'          => 'Pending',
        ]);

        return redirect()->route('home')->with('success', "Laporan $reportCode berhasil dikirim dengan status Pending!");
    }

    // 4. Dashboard Admin & Satpam
    public function adminDashboard()
    {
        $reports = Report::latest()->get();

        $stats = [
            'total'   => Report::count(),
            'hilang'  => Report::where('type', 'hilang')->count(),
            'temuan'  => Report::where('type', 'temuan')->count(),
            'selesai' => Report::where('status', 'Selesai')->count(),
        ];

        // Data grafik 6 bulan terakhir buat Chart.js
        $months = [];
        $hilangData = [];
        $temuanData = [];
        $selesaiData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->translatedFormat('M Y');
            $hilangData[] = Report::where('type', 'hilang')->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->count();
            $temuanData[] = Report::where('type', 'temuan')->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->count();
            $selesaiData[] = Report::where('status', 'Selesai')->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->count();
        }

        return view('admin.dashboard', compact('reports', 'stats', 'months', 'hilangData', 'temuanData', 'selesaiData'));
    }

    // 5. Quick Status Update (1 Klik)
    public function updateStatus(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:Pending,Diproses,Selesai',
        ]);

        $report->update(['status' => $request->status]);

        return back()->with('success', "Status {$report->report_code} diubah ke {$request->status}.");
    }

    // 6. Export Rekap PDF
    public function exportPdf()
    {
        $reports = Report::latest()->get();
        $pdf = Pdf::loadView('admin.rekap-pdf', compact('reports'));
        return $pdf->download('rekap-cariin-id-' . date('Y-m-d') . '.pdf');
    }
}