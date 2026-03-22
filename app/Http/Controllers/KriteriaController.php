<?php

namespace App\Http\Controllers;

use App\Models\KriteriaPenilaian;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $kriteria = KriteriaPenilaian::all();
        return view('kriteria.index', compact('kriteria'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:100',
            'bobot' => 'required|integer|min:1|max:100',
        ]);

        try {
            KriteriaPenilaian::create($request->all());
            return redirect()->route('kriteria.index')
                ->with('success', 'Kriteria berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kriteria: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KriteriaPenilaian $kriteria) // Ubah dari $kriterium jadi $kriteria
    {
        return view('kriteria.edit', compact('kriteria')); // Kirim dengan nama $kriteria
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KriteriaPenilaian $kriteria) // Ubah dari $kriterium jadi $kriteria
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:100',
            'bobot' => 'required|integer|min:1|max:100',
        ]);

        try {
            $kriteria->update($request->all());
            return redirect()->route('kriteria.index')
                ->with('success', 'Kriteria berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kriteria: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KriteriaPenilaian $kriteria) // Ubah dari $kriterium jadi $kriteria
    {
        try {
            // Cek apakah kriteria sudah digunakan di penilaian
            $jumlahPenilaian = $kriteria->detailPenilaian()->count();

            if ($jumlahPenilaian > 0) {
                return redirect()->route('kriteria.index')
                    ->with('error', "Kriteria {$kriteria->nama_kriteria} tidak dapat dihapus karena sudah digunakan dalam {$jumlahPenilaian} penilaian.");
            }

            $kriteria->delete();
            return redirect()->route('kriteria.index')
                ->with('success', 'Kriteria berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus kriteria: ' . $e->getMessage());
        }
    }
}
