@extends('layouts.app')

@section('title', 'Dashboard Tim Penilai')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-clipboard-check text-primary"></i> Dashboard Tim Penilai
                </h2>
                <p class="text-muted">
                    Selamat datang, <strong>{{ Auth::user()->name }}</strong>!
                    {{ now()->format('d F Y') }}
                </p>
            </div>
            <div>
                <a href="{{ route('penilaian.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Input Penilaian Baru
                </a>
                <a href="{{ route('penilaian.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-list"></i> Semua Penilaian
                </a>
            </div>
        </div>
    </div>
</div>

<!-- STATISTIK CARD -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Total Penilaian</h6>
                        <h2 class="display-6 mb-0">{{ $totalPenilaianSaya }}</h2>
                        <small class="text-white-50">Semua waktu</small>
                    </div>
                    <i class="bi bi-clipboard-data fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Bulan Ini</h6>
                        <h2 class="display-6 mb-0">{{ $penilaianBulanIni }}</h2>
                        <small class="text-white-50">{{ now()->format('F Y') }}</small>
                    </div>
                    <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Minggu Ini</h6>
                        <h2 class="display-6 mb-0">{{ $penilaianMingguIni }}</h2>
                        <small class="text-white-50">7 hari terakhir</small>
                    </div>
                    <i class="bi bi-calendar-week fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Rata-rata Skor</h6>
                        <h2 class="display-6 mb-0">{{ number_format($rataRataSkor, 1) }}</h2>
                        <small class="text-white-50">dari 100</small>
                    </div>
                    <i class="bi bi-star fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK DAN STATISTIK -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-bar-chart"></i> Grafik Penilaian 6 Minggu Terakhir
                </h5>
            </div>
            <div class="card-body">
                @if($grafikMingguan->count() > 0)
                <canvas id="grafikMingguan" height="200"></canvas>
                @else
                <div class="alert alert-info text-center py-4">
                    <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                    <p>Belum ada data penilaian untuk ditampilkan dalam grafik.</p>
                    <a href="{{ route('penilaian.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus"></i> Input Penilaian Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-trophy"></i> Pencapaian
                </h5>
            </div>
            <div class="card-body">
                @if($penilaianTertinggi)
                <div class="text-center mb-4">
                    <div class="display-1 text-warning">🏆</div>
                    <h4>Penilaian Tertinggi</h4>
                    <p class="mb-1">{{ $penilaianTertinggi->kelas->nama_kelas ?? '-' }}</p>
                    <h3 class="text-primary">{{ number_format($penilaianTertinggi->total_skor, 2) }}</h3>
                    <small class="text-muted">{{ $penilaianTertinggi->tanggal_penilaian }}</small>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-emoji-neutral fs-1 d-block mb-3 text-muted"></i>
                    <p class="text-muted">Belum ada pencapaian</p>
                </div>
                @endif

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <span>Target Bulanan:</span>
                    <span class="fw-bold">{{ $penilaianBulanIni }} / 20</span>
                </div>
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar bg-success"
                         role="progressbar"
                         style="width: {{ min(($penilaianBulanIni / 20) * 100, 100) }}%"></div>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Target Mingguan:</span>
                    <span class="fw-bold">{{ $penilaianMingguIni }} / 5</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-info"
                         role="progressbar"
                         style="width: {{ min(($penilaianMingguIni / 5) * 100, 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RIWAYAT PENILAIAN DAN KELAS FAVORIT -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history"></i> Riwayat Penilaian Terbaru
                </h5>
                <a href="{{ route('penilaian.index') }}" class="btn btn-sm btn-link">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Kelas</th>
                                <th>Total Skor</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatPenilaian as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_penilaian)->format('d/m/Y') }}</td>
                                <td>
                                    <strong>{{ $item->kelas->nama_kelas ?? '-' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item->kelas->jurusan ?? '-' }}</small>
                                </td>
                                <td>
                                    <h6 class="mb-0">{{ number_format($item->total_skor, 2) }}</h6>
                                </td>
                                <td>
                                    @if($item->total_skor >= 85)
                                        <span class="badge bg-success">Sangat Baik</span>
                                    @elseif($item->total_skor >= 70)
                                        <span class="badge bg-primary">Baik</span>
                                    @elseif($item->total_skor >= 55)
                                        <span class="badge bg-warning">Cukup</span>
                                    @else
                                        <span class="badge bg-danger">Kurang</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('penilaian.show', $item->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                                    <p class="text-muted mb-0">Belum ada riwayat penilaian</p>
                                    <a href="{{ route('penilaian.create') }}" class="btn btn-primary btn-sm mt-3">
                                        <i class="bi bi-plus"></i> Input Penilaian
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-star"></i> Kelas Favorit Dinilai
                </h5>
            </div>
            <div class="card-body">
                @if($kelasFavorit->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($kelasFavorit as $index => $item)
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                            {{ $item->kelas->nama_kelas ?? '-' }}
                        </div>
                        <span class="badge bg-info rounded-pill">{{ $item->total }}x</span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted text-center py-3">Belum ada data</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-calendar"></i> Kalender Penilaian
                </h5>
            </div>
            <div class="card-body">
                @if(count($kalenderPenilaian) > 0)
                <div class="d-flex flex-wrap gap-1">
                    @foreach($kalenderPenilaian as $tanggal)
                    <span class="badge bg-success p-2 mb-1"
                          title="{{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}">
                        {{ \Carbon\Carbon::parse($tanggal)->format('d/m') }}
                    </span>
                    @endforeach
                </div>
                <small class="text-muted d-block mt-2">
                    {{ count($kalenderPenilaian) }} hari dengan penilaian
                </small>
                @else
                <p class="text-muted text-center py-3">Belum ada jadwal penilaian</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- TOMBOL AKSI CEPAT -->
<div class="row">
    <div class="col-md-12">
        <div class="card bg-light">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('penilaian.create') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-plus-circle fs-4 d-block mb-2"></i>
                            <span>Input Penilaian</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('penilaian.index') }}" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-list-ul fs-4 d-block mb-2"></i>
                            <span>Lihat Semua</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-info w-100 py-3">
                            <i class="bi bi-file-text fs-4 d-block mb-2"></i>
                            <span>Laporan</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.export-pdf') }}" class="btn btn-outline-danger w-100 py-3">
                            <i class="bi bi-file-pdf fs-4 d-block mb-2"></i>
                            <span>Export PDF</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($grafikMingguan->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('grafikMingguan').getContext('2d');

    const labels = {!! json_encode($grafikMingguan->map(function($item) {
        return 'Minggu ke-' . $item->minggu;
    })) !!};

    const data = {!! json_encode($grafikMingguan->pluck('total')) !!};

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Penilaian',
                data: data,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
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
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endif
@endpush
