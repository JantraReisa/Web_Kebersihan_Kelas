@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Dashboard SIPEKEL</h2>
    </div>
</div>

@if(Auth::user()->role == 'admin')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Kelas</h5>
                <p class="card-text display-4">{{ $totalKelas ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Kriteria</h5>
                <p class="card-text display-4">{{ $totalKriteria ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Penilaian</h5>
                <p class="card-text display-4">{{ $totalPenilaian ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Tim Penilai</h5>
                <p class="card-text display-4">{{ $totalPenilai ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Kelas Terbersih Pekan Ini</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Kelas</th>
                            <th>Total Skor</th>
                            <th>Tanggal Penilaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelasTerbersih ?? [] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $item->total_skor ?? 0 }}</td>
                            <td>{{ $item->tanggal_penilaian ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data penilaian</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Akses Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'penilai')
                    <a href="{{ route('penilaian.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Input Penilaian
                    </a>
                    @endif

                    @if(Auth::user()->role == 'admin')
                    <a href="{{ route('kelas.index') }}" class="btn btn-info">
                        <i class="bi bi-building"></i> Kelola Kelas
                    </a>
                    <a href="{{ route('kriteria.index') }}" class="btn btn-warning">
                        <i class="bi bi-list-check"></i> Kelola Kriteria
                    </a>
                    @endif

                    <a href="{{ route('laporan.index') }}" class="btn btn-success">
                        <i class="bi bi-file-text"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
