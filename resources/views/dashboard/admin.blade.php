@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>
            <i class="bi bi-speedometer2"></i> Dashboard Admin
        </h2>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}! Kelola data master dan pantau penilaian kebersihan.</p>
    </div>
</div>

<!-- STATISTIK CARD -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Kelas</h6>
                        <h2 class="display-6">{{ $totalKelas }}</h2>
                    </div>
                    <i class="bi bi-building fs-1 opacity-50"></i>
                </div>
                <a href="{{ route('kelas.index') }}" class="text-white text-decoration-none small">
                    Kelola Kelas <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Kriteria</h6>
                        <h2 class="display-6">{{ $totalKriteria }}</h2>
                    </div>
                    <i class="bi bi-list-check fs-1 opacity-50"></i>
                </div>
                <a href="{{ route('kriteria.index') }}" class="text-white text-decoration-none small">
                    Kelola Kriteria <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Penilaian</h6>
                        <h2 class="display-6">{{ $totalPenilaian }}</h2>
                    </div>
                    <i class="bi bi-clipboard-data fs-1 opacity-50"></i>
                </div>
                <a href="{{ route('laporan.index') }}" class="text-white text-decoration-none small">
                    Lihat Laporan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Tim Penilai</h6>
                        <h2 class="display-6">{{ $totalPenilai }}</h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
                <span class="text-white small">Aktif</span>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK DAN KELAS TERBERSIH -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Grafik Penilaian 30 Hari Terakhir</h5>
            </div>
            <div class="card-body">
                @if($penilaianPerHari->count() > 0)
                <canvas id="penilaianChart" height="250"></canvas>
                @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Belum ada data penilaian untuk ditampilkan.
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Kelas Terbersih Pekan Ini</h5>
            </div>
            <div class="card-body">
                @if($kelasTerbersih->count() > 0)
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Kelas</th>
                            <th>Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kelasTerbersih as $index => $item)
                        <tr>
                            <td>
                                @if($index == 0)
                                    <span class="badge bg-warning">🏆 Juara</span>
                                @elseif($index == 1)
                                    <span class="badge bg-secondary">🥈</span>
                                @elseif($index == 2)
                                    <span class="badge bg-danger">🥉</span>
                                @else
                                    #{{ $index + 1 }}
                                @endif
                            </td>
                            <td>{{ $item->kelas->nama_kelas ?? 'Unknown' }}</td>
                            <td>{{ number_format($item->total_skor, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-muted text-center">Belum ada penilaian minggu ini</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- AKSI CEPAT UNTUK ADMIN (TANPA INPUT PENILAIAN) -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('kelas.index') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-building"></i> Kelola Kelas
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('kriteria.index') }}" class="btn btn-outline-success w-100 mb-2">
                            <i class="bi bi-list-check"></i> Kelola Kriteria
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-info w-100 mb-2">
                            <i class="bi bi-file-text"></i> Lihat Laporan
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.export-pdf') }}" class="btn btn-outline-danger w-100 mb-2">
                            <i class="bi bi-file-pdf"></i> Export Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TAMBAHKAN CHART JS -->
@push('scripts')
@if($penilaianPerHari->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('penilaianChart').getContext('2d');

    const data = {
        labels: [@foreach($penilaianPerHari as $p) '{{ $p->tanggal }}', @endforeach],
        datasets: [{
            label: 'Jumlah Penilaian',
            data: [@foreach($penilaianPerHari as $p) {{ $p->total }}, @endforeach],
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            tension: 0.1
        }]
    };

    new Chart(ctx, {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endif
@endpush
@endsection
