<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'jurusan' => 'required|string|max:50',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        try {
            Kelas::create($request->all());
            return redirect()->route('kelas.index')
                ->with('success', 'Kelas berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kelas: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kelas $kelas)
    {
        return view('kelas.edit', compact('kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'jurusan' => 'required|string|max:50',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        try {
            $kelas->update([
                'nama_kelas' => $request->nama_kelas,
                'jurusan' => $request->jurusan,
                'tahun_ajaran' => $request->tahun_ajaran,
            ]);

            return redirect()->route('kelas.index')
                ->with('success', 'Kelas ' . $request->nama_kelas . ' berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kelas: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kelas $kelas): RedirectResponse
    {
        DB::beginTransaction();

        try {
            // CEK: Gunakan MODEL Penilaian, BUKAN PenilaianController
            $penilaianCount = Penilaian::where('kelas_id', $kelas->id)->count();

            if ($penilaianCount > 0) {
                DB::rollBack();
                return redirect()->route('kelas.index')
                    ->with('error', "Kelas {$kelas->nama_kelas} tidak dapat dihapus karena memiliki {$penilaianCount} data penilaian terkait.");
            }

            $namaKelas = $kelas->nama_kelas . ' ' . $kelas->jurusan;

            // Hapus kelas
            $kelas->delete();

            DB::commit();

            return redirect()->route('kelas.index')
                ->with('success', "Kelas {$namaKelas} berhasil dihapus.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting kelas: ' . $e->getMessage());

            return redirect()->route('kelas.index')
                ->with('error', 'Gagal menghapus kelas: ' . $e->getMessage());
        }
    }

        /**
     * Display a listing of classes for Guru (view only)
     */
    public function guruIndex()
    {
        $kelas = Kelas::withCount('penilaian')->get();

        // Statistik tambahan
        $totalKelas = $kelas->count();
        $kelasSudahDinilai = Kelas::has('penilaian')->count();
        $kelasBelumDinilai = $totalKelas - $kelasSudahDinilai;

        // Kelas dengan rata-rata tertinggi
        $kelasTerbaik = Kelas::withAvg('penilaian', 'total_skor')
            ->having('penilaian_avg_total_skor', '>', 0)
            ->orderBy('penilaian_avg_total_skor', 'desc')
            ->first();

        return view('guru.index', compact(
            'kelas',
            'totalKelas',
            'kelasSudahDinilai',
            'kelasBelumDinilai',
            'kelasTerbaik'
        ));
    }

    /**
     * Display the specified class for Guru (view only)
     */
    public function guruShow(Kelas $kelas)
    {
        $kelas->load(['penilaian' => function($query) {
            $query->latest()->with('user');
        }]);

        $rataRata = $kelas->penilaian->avg('total_skor');
        $totalPenilaian = $kelas->penilaian->count();

        return view('kelas.guru-show', compact('kelas', 'rataRata', 'totalPenilaian'));
    }
}
