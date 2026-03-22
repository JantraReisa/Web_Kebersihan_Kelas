@extends('layouts.app')

@section('title', 'Data Kelas')

@section('breadcrumb')
<li class="breadcrumb-item">Data Kelas</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-building text-primary"></i> Data Kelas SMKN 1 Maja
                </h2>
                <p class="text-muted">
                    Informasi lengkap kelas dan statistik kebersihan (Mode View Only)
                </p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- STATISTIK CARD -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Total Kelas</h6>
                        <h2 class="display-6 mb-0">{{ $totalKelas }}</h2>
                    </div>
                    <i class="bi bi-building fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Kelas Sudah Dinilai</h6>
                        <h2 class="display-6 mb-0">{{ $kelasSudahDinilai }}</h2>
                    </div>
                    <i class="bi bi-check-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Kelas Belum Dinilai</h6>
                        <h2 class="display-6 mb-0">{{ $kelasBelumDinilai }}</h2>
                    </div>
                    <i class="bi bi-hourglass fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KELAS TERBAIK -->
@if($kelasTerbaik)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-trophy"></i> Kelas dengan Rata-rata Kebersihan Tertinggi
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="display-1">🏆</div>
                    </div>
                    <div class="col-md-10">
                        <h3>{{ $kelasTerbaik->nama_kelas }} ({{ $kelasTerbaik->jurusan }})</h3>
                        <p class="mb-2">Tahun Ajaran: {{ $kelasTerbaik->tahun_ajaran }}</p>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success p-2 me-3">
                                Rata-rata: {{ number_format($kelasTerbaik->penilaian_avg_total_skor, 2) }}
                            </span>
                            <span class="badge bg-info p-2">
                                Total Penilaian: {{ $kelasTerbaik->penilaian_count }}x
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- TABEL KELAS -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-list-ul"></i> Daftar Semua Kelas
                    </h5>
                    <span class="badge bg-secondary">Mode Lihat Saja</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Jurusan</th>
                                <th>Tahun Ajaran</th>
                                <th>Total Penilaian</th>
                                <th>Rata-rata Skor</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelas as $key => $item)
                            @php
                                $rataKelas = $item->penilaian->avg('total_skor') ?? 0;
                                $jumlahPenilaian = $item->penilaian->count();

                                if($rataKelas >= 85) {
                                    $status = 'Sangat Baik';
                                    $badge = 'success';
                                } elseif($rataKelas >= 70) {
                                    $status = 'Baik';
                                    $badge = 'primary';
                                } elseif($rataKelas >= 55) {
                                    $status = 'Cukup';
                                    $badge = 'warning';
                                } elseif($rataKelas > 0) {
                                    $status = 'Kurang';
                                    $badge = 'danger';
                                } else {
                                    $status = 'Belum Dinilai';
                                    $badge = 'secondary';
                                }
                            @endphp
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td><strong>{{ $item->nama_kelas }}</strong></td>
                                <td>{{ $item->jurusan }}</td>
                                <td>{{ $item->tahun_ajaran }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $jumlahPenilaian }}x</span>
                                </td>
                                <td class="text-center">
                                    @if($rataKelas > 0)
                                        <strong>{{ number_format($rataKelas, 2) }}</strong>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $badge }}">{{ $status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('guru.kelas.show', $item->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
