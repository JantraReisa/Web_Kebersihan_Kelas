<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Kelas;
use App\Models\KriteriaPenilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    /**
     * Display a listing of penilaian.
     */
    public function index()
    {
        // Ambil data penilaian sesuai role
        if (Auth::user()->role == 'admin') {
            $penilaian = Penilaian::with('kelas', 'user')->latest()->get();
        } else {
            // Tim penilai hanya melihat penilaian sendiri
            $penilaian = Penilaian::with('kelas')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('penilaian.index', compact('penilaian'));
    }

    /**
     * Show form for creating new penilaian.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $kriteria = KriteriaPenilaian::all();

        return view('penilaian.create', compact('kelas', 'kriteria'));
    }

    /**
     * Store new penilaian.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_penilaian' => 'required|date',
            'foto_bukti' => 'nullable|image|max:2048',
            'nilai' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            // Upload foto
            $fotoPath = null;
            if ($request->hasFile('foto_bukti')) {
                $fotoPath = $request->file('foto_bukti')->store('foto-penilaian', 'public');
            }

            // Hitung total skor
            $totalSkor = 0;
            $kriteria = KriteriaPenilaian::all()->keyBy('id');

            foreach ($request->nilai as $kriteriaId => $nilai) {
                if (isset($kriteria[$kriteriaId])) {
                    $totalSkor += ($nilai * $kriteria[$kriteriaId]->bobot / 100);
                }
            }

            // Simpan penilaian
            $penilaian = Penilaian::create([
                'kelas_id' => $request->kelas_id,
                'user_id' => Auth::id(),
                'tanggal_penilaian' => $request->tanggal_penilaian,
                'foto_bukti' => $fotoPath,
                'total_skor' => $totalSkor
            ]);

            // Simpan detail penilaian
            foreach ($request->nilai as $kriteriaId => $nilai) {
                \App\Models\DetailPenilaian::create([
                    'penilaian_id' => $penilaian->id,
                    'kriteria_id' => $kriteriaId,
                    'nilai' => $nilai
                ]);
            }

            DB::commit();

            return redirect()->route('penilaian.index')
                ->with('success', 'Penilaian berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified penilaian.
     */
    public function show(Penilaian $penilaian)
    {
        // Cek akses
        if (Auth::user()->role != 'admin' && $penilaian->user_id != Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $penilaian->load('kelas', 'user', 'detailPenilaian.kriteria');

        return view('penilaian.show', compact('penilaian'));
    }

    /**
     * Show form for editing penilaian.
     */
    public function edit(Penilaian $penilaian)
    {
        // Cek akses (hanya admin atau penilai yang membuat)
        if (Auth::user()->role != 'admin' && $penilaian->user_id != Auth::id()) {
            abort(403);
        }

        $kelas = Kelas::all();
        $kriteria = KriteriaPenilaian::all();

        return view('penilaian.edit', compact('penilaian', 'kelas', 'kriteria'));
    }

    /**
     * Update penilaian.
     */
    public function update(Request $request, Penilaian $penilaian)
    {
        // Cek akses
        if (Auth::user()->role != 'admin' && $penilaian->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_penilaian' => 'required|date',
            'foto_bukti' => 'nullable|image|max:2048',
            'nilai' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            // Upload foto baru jika ada
            if ($request->hasFile('foto_bukti')) {
                $fotoPath = $request->file('foto_bukti')->store('foto-penilaian', 'public');
                $penilaian->foto_bukti = $fotoPath;
            }

            // Hitung ulang total skor
            $totalSkor = 0;
            $kriteria = KriteriaPenilaian::all()->keyBy('id');

            foreach ($request->nilai as $kriteriaId => $nilai) {
                if (isset($kriteria[$kriteriaId])) {
                    $totalSkor += ($nilai * $kriteria[$kriteriaId]->bobot / 100);
                }
            }

            // Update penilaian
            $penilaian->kelas_id = $request->kelas_id;
            $penilaian->tanggal_penilaian = $request->tanggal_penilaian;
            $penilaian->total_skor = $totalSkor;
            $penilaian->save();

            // Hapus detail lama
            $penilaian->detailPenilaian()->delete();

            // Simpan detail baru
            foreach ($request->nilai as $kriteriaId => $nilai) {
                \App\Models\DetailPenilaian::create([
                    'penilaian_id' => $penilaian->id,
                    'kriteria_id' => $kriteriaId,
                    'nilai' => $nilai
                ]);
            }

            DB::commit();

            return redirect()->route('penilaian.show', $penilaian)
                ->with('success', 'Penilaian berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui penilaian: ' . $e->getMessage());
        }
    }

    /**
     * Remove penilaian.
     */
    public function destroy(Penilaian $penilaian)
    {
        // Cek akses
        if (Auth::user()->role != 'admin' && $penilaian->user_id != Auth::id()) {
            abort(403);
        }

        try {
            // Hapus detail penilaian dulu
            $penilaian->detailPenilaian()->delete();

            // Hapus file foto jika ada
            if ($penilaian->foto_bukti && \Storage::disk('public')->exists($penilaian->foto_bukti)) {
                \Storage::disk('public')->delete($penilaian->foto_bukti);
            }

            // Hapus penilaian
            $penilaian->delete();

            return redirect()->route('penilaian.index')
                ->with('success', 'Penilaian berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus penilaian: ' . $e->getMessage());
        }
    }
}
