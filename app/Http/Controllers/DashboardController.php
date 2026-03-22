<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\KriteriaPenilaian;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard berdasarkan role user
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        } elseif ($user->role === 'penilai') {
            return $this->timPenilaiDashboard();
        } else {
            return $this->guruDashboard();
        }
    }

    /**
     * Dashboard untuk Admin
     */
    private function adminDashboard(): View
    {
        $totalKelas = Kelas::count();
        $totalKriteria = KriteriaPenilaian::count();
        $totalPenilaian = Penilaian::count();
        $totalPenilai = User::where('role', 'penilai')->count();

        // Kelas terbersih pekan ini
        $kelasTerbersih = Penilaian::with('kelas')
            ->where('tanggal_penilaian', '>=', now()->subDays(7))
            ->orderBy('total_skor', 'desc')
            ->take(5)
            ->get();

        // Statistik penilaian per hari
        $penilaianPerHari = Penilaian::selectRaw('DATE(tanggal_penilaian) as tanggal, count(*) as total')
            ->where('tanggal_penilaian', '>=', now()->subDays(30))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('dashboard.admin', compact(
            'totalKelas',
            'totalKriteria',
            'totalPenilaian',
            'totalPenilai',
            'kelasTerbersih',
            'penilaianPerHari'
        ));
    }

    /**
     * Dashboard untuk Tim Penilai - DIPERBARUI
     */
    private function timPenilaiDashboard(): View
    {
        $userId = Auth::id();

        // Statistik utama
        $totalPenilaianSaya = Penilaian::where('user_id', $userId)->count();
        $penilaianBulanIni = Penilaian::where('user_id', $userId)
            ->whereMonth('tanggal_penilaian', now()->month)
            ->whereYear('tanggal_penilaian', now()->year)
            ->count();
        $penilaianMingguIni = Penilaian::where('user_id', $userId)
            ->where('tanggal_penilaian', '>=', now()->startOfWeek())
            ->count();

        // Rata-rata skor penilaian saya
        $rataRataSkor = Penilaian::where('user_id', $userId)
            ->avg('total_skor') ?? 0;

        // Riwayat penilaian terbaru (10 data)
        $riwayatPenilaian = Penilaian::with('kelas')
            ->where('user_id', $userId)
            ->orderBy('tanggal_penilaian', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Grafik penilaian per minggu (6 minggu terakhir)
        $grafikMingguan = Penilaian::select(
                DB::raw('YEAR(tanggal_penilaian) as tahun'),
                DB::raw('WEEK(tanggal_penilaian) as minggu'),
                DB::raw('COUNT(*) as total')
            )
            ->where('user_id', $userId)
            ->where('tanggal_penilaian', '>=', now()->subWeeks(6))
            ->groupBy('tahun', 'minggu')
            ->orderBy('tahun', 'desc')
            ->orderBy('minggu', 'desc')
            ->get();

        // Kelas yang paling sering dinilai
        $kelasFavorit = Penilaian::with('kelas')
            ->select('kelas_id', DB::raw('COUNT(*) as total'))
            ->where('user_id', $userId)
            ->groupBy('kelas_id')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        // Penilaian tertinggi
        $penilaianTertinggi = Penilaian::with('kelas')
            ->where('user_id', $userId)
            ->orderBy('total_skor', 'desc')
            ->first();

        // Kalender penilaian (tanggal-tanggal yang sudah dinilai)
        $kalenderPenilaian = Penilaian::where('user_id', $userId)
            ->select('tanggal_penilaian')
            ->distinct()
            ->orderBy('tanggal_penilaian', 'desc')
            ->take(30)
            ->pluck('tanggal_penilaian')
            ->toArray();

        return view('dashboard.penilai', compact(
            'totalPenilaianSaya',
            'penilaianBulanIni',
            'penilaianMingguIni',
            'rataRataSkor',
            'riwayatPenilaian',
            'grafikMingguan',
            'kelasFavorit',
            'penilaianTertinggi',
            'kalenderPenilaian'
        ));
    }

    /**
     * Dashboard untuk Guru
     */
    private function guruDashboard(): View
{
    // Statistik umum
    $totalPenilaian = Penilaian::count();
    $totalKelas = Kelas::count();
    $totalTimPenilai = User::where('role', 'tim_penilai')->count();

    // 10 penilaian terbaru semua kelas
    $penilaianTerbaru = Penilaian::with('kelas', 'user')
        ->latest()
        ->take(10)
        ->get();

    // Rata-rata skor per kelas
    $rataRataKelas = Penilaian::selectRaw('kelas_id, AVG(total_skor) as rata_rata, COUNT(*) as jumlah_penilaian')
        ->with('kelas')
        ->groupBy('kelas_id')
        ->orderBy('rata_rata', 'desc')
        ->get();

    // Kelas terbaik (top 5)
    $kelasTerbaik = $rataRataKelas->take(5);

    // Grafik perkembangan kebersihan per minggu (6 minggu terakhir)
    $grafikMingguan = Penilaian::select(
            DB::raw('YEAR(tanggal_penilaian) as tahun'),
            DB::raw('WEEK(tanggal_penilaian) as minggu'),
            DB::raw('AVG(total_skor) as rata_rata'),
            DB::raw('COUNT(*) as total')
        )
        ->where('tanggal_penilaian', '>=', now()->subWeeks(6))
        ->groupBy('tahun', 'minggu')
        ->orderBy('tahun', 'desc')
        ->orderBy('minggu', 'desc')
        ->get();

    // Statistik berdasarkan kategori nilai
    $kategoriNilai = [
        'sangat_baik' => Penilaian::where('total_skor', '>=', 85)->count(),
        'baik' => Penilaian::whereBetween('total_skor', [70, 84.99])->count(),
        'cukup' => Penilaian::whereBetween('total_skor', [55, 69.99])->count(),
        'kurang' => Penilaian::where('total_skor', '<', 55)->count(),
    ];

    // Kelas yang belum pernah dinilai
    $kelasBelumDinilai = Kelas::whereNotIn('id', function($query) {
        $query->select('kelas_id')->from('penilaian')->distinct();
    })->get();

    // Penilaian tertinggi sepanjang masa
    $penilaianTertinggi = Penilaian::with('kelas', 'user')
        ->orderBy('total_skor', 'desc')
        ->first();

    // Penilaian terendah sepanjang masa
    $penilaianTerendah = Penilaian::with('kelas', 'user')
        ->orderBy('total_skor', 'asc')
        ->first();

    // Trend peningkatan (bandingkan bulan ini dengan bulan lalu)
    $bulanIni = Penilaian::whereMonth('tanggal_penilaian', now()->month)
        ->whereYear('tanggal_penilaian', now()->year)
        ->avg('total_skor') ?? 0;

    $bulanLalu = Penilaian::whereMonth('tanggal_penilaian', now()->subMonth()->month)
        ->whereYear('tanggal_penilaian', now()->subMonth()->year)
        ->avg('total_skor') ?? 0;

    $trend = $bulanLalu > 0 ? (($bulanIni - $bulanLalu) / $bulanLalu * 100) : 0;

    return view('dashboard.guru', compact(
        'totalPenilaian',
        'totalKelas',
        'totalTimPenilai',
        'penilaianTerbaru',
        'rataRataKelas',
        'kelasTerbaik',
        'grafikMingguan',
        'kategoriNilai',
        'kelasBelumDinilai',
        'penilaianTertinggi',
        'penilaianTerendah',
        'bulanIni',
        'bulanLalu',
        'trend'
    ));
    }
}
