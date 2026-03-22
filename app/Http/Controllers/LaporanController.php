<?php
namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penilaian::with('kelas', 'user');

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_penilaian', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_penilaian', '<=', $request->tanggal_selesai);
        }

        $penilaian = $query->latest()->get();
        $kelas = Kelas::all();

        return view('laporan.index', compact('penilaian', 'kelas'));
    }

    public function exportPdf(Request $request)
    {
        // Logic export PDF
        $penilaian = Penilaian::with('kelas')->latest()->get();
        $pdf = PDF::loadView('laporan.pdf', compact('penilaian'));
        return $pdf->download('laporan-penilaian-kebersihan.pdf');
    }

    public function exportExcel(Request $request)
    {
        // Logic export Excel
        // Bisa menggunakan package maatwebsite/excel
    }
}
