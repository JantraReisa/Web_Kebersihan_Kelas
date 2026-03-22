@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard Guru</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-book text-primary"></i> Dashboard Guru
                </h2>
                <p class="text-muted">
                    Selamat datang, <strong>{{ Auth::user()->name }}</strong>!
                    Pantau kebersihan kelas secara real-time.
                    <br><small>{{ now()->format('l, d F Y') }}</small>
                </p>
            </div>
            <div>
                <a href="{{ route('laporan.index') }}" class="btn btn-success">
                    <i class="bi bi-file-text"></i> Lihat Laporan Lengkap
                </a>
                <a href="{{ route('laporan.export-pdf') }}" class="btn btn-danger">
                    <i class="bi bi-file-pdf"></i> Export PDF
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
                        <h2 class="display-6 mb-0">{{ $totalPenilaian }}</h2>
                        <small class="text-white-50">Semua waktu</small>
                    </div>
                    <i class="bi bi-clipboard-data fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <small class="text-white-50">Update terakhir: {{ now()->format('H:i') }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Total Kelas</h6>
                        <h2 class="display-6 mb-0">{{ $totalKelas }}</h2>
                        <small class="text-white-50">Terdaftar</small>
                    </div>
                    <i class="bi bi-building fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <small class="text-white-50">{{ $kelasBelumDinilai->count() }} kelas belum dinilai</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Tim Penilai</h6>
                        <h2 class="display-6 mb-0">{{ $totalTimPenilai }}</h2>
                        <small class="text-white-50">Aktif</small>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <small class="text-white-50">Tim kebersihan sekolah</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Rata-rata Skor</h6>
                        <h2 class="display-6 mb-0">{{ number_format($bulanIni, 1) }}</h2>
                        <small class="text-white-50">Bulan ini</small>
                    </div>
                    <i class="bi bi-star fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                @if($trend > 0)
                    <small class="text-white-50">
                        <i class="bi bi-arrow-up"></i> Naik {{ number_format($trend, 1) }}% dari bulan lalu
                    </small>
                @elseif($trend < 0)
                    <small class="text-white-50">
                        <i class="bi bi-arrow-down"></i> Turun {{ number_format(abs($trend), 1) }}% dari bulan lalu
                    </small>
                @else
                    <small class="text-white-50">Stabil dari bulan lalu</small>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK DAN STATISTIK -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up text-primary"></i> Grafik Rata-rata Kebersihan (6 Minggu)
                    </h5>
                    <span class="badge bg-info">Update Mingguan</span>
                </div>
            </div>
            <div class="card-body">
                @if($grafikMingguan->count() > 0)
                <canvas id="grafikMingguan" height="300"></canvas>
                @else
                <div class="alert alert-info text-center py-5">
                    <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                    <h5>Belum ada data untuk grafik</h5>
                    <p class="text-muted">Data akan muncul setelah ada penilaian</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart text-primary"></i> Distribusi Kategori
                </h5>
            </div>
            <div class="card-body">
                @if(array_sum($kategoriNilai) > 0)
                <canvas id="pieChart" height="250"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><span class="badge bg-success me-2">&nbsp;</span> Sangat Baik (≥85)</span>
                        <span class="fw-bold">{{ $kategoriNilai['sangat_baik'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><span class="badge bg-primary me-2">&nbsp;</span> Baik (70-84)</span>
                        <span class="fw-bold">{{ $kategoriNilai['baik'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><span class="badge bg-warning me-2">&nbsp;</span> Cukup (55-69)</span>
                        <span class="fw-bold">{{ $kategoriNilai['cukup'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><span class="badge bg-danger me-2">&nbsp;</span> Kurang (<55)</span>
                        <span class="fw-bold">{{ $kategoriNilai['kurang'] }}</span>
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-pie-chart fs-1 text-muted d-block mb-3"></i>
                    <p class="text-muted">Belum ada data</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- KELAS TERBAIK & REKOMENDASI -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-trophy text-warning"></i> Top 5 Kelas Terbersih
                    </h5>
                    <span class="badge bg-warning text-dark">Rata-rata Tertinggi</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Peringkat</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Rata-rata</th>
                                <th>Penilaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelasTerbaik as $index => $item)
                            <tr>
                                <td>
                                    @if($index == 0)
                                        <span class="badge bg-warning">🥇 Juara</span>
                                    @elseif($index == 1)
                                        <span class="badge bg-secondary">🥈</span>
                                    @elseif($index == 2)
                                        <span class="badge bg-danger">🥉</span>
                                    @else
                                        #{{ $index + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $item->kelas->nama_kelas ?? '-' }}</strong></td>
                                <td>{{ $item->kelas->jurusan ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success">{{ number_format($item->rata_rata, 2) }}</span>
                                </td>
                                <td>{{ $item->jumlah_penilaian }}x</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <p class="text-muted mb-0">Belum ada data</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-primary">Lihat Semua Peringkat</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle text-danger"></i> Perlu Perhatian
                    </h5>
                    <span class="badge bg-danger">Kelas dengan Skor Rendah</span>
                </div>
            </div>
            <div class="card-body">
                @if($kelasBelumDinilai->count() > 0)
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle"></i>
                    <strong>{{ $kelasBelumDinilai->count() }} kelas</strong> belum pernah dinilai:
                </div>
                <div class="list-group">
                    @foreach($kelasBelumDinilai as $kelas)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-building me-2"></i>
                            <strong>{{ $kelas->nama_kelas }}</strong>
                            <br><small class="text-muted">{{ $kelas->jurusan }} - {{ $kelas->tahun_ajaran }}</small>
                        </div>
                        <span class="badge bg-warning">Belum Dinilai</span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> Semua kelas sudah pernah dinilai. Bagus!
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- RIWAYAT PENILAIAN TERBARU -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history text-primary"></i> 10 Penilaian Terbaru
                    </h5>
                    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-link">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Kelas</th>
                                <th>Penilai</th>
                                <th>Skor</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penilaianTerbaru as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_penilaian)->format('d/m/Y H:i') }}</td>
                                <td>
                                    <strong>{{ $item->kelas->nama_kelas ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $item->kelas->jurusan ?? '-' }}</small>
                                </td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>
                                    <h5 class="mb-0">{{ number_format($item->total_skor, 2) }}</h5>
                                </td>
                                <td>
                                    @php
                                        $skor = $item->total_skor;
                                        if($skor >= 85) {
                                            $badge = 'success';
                                            $text = 'Sangat Baik';
                                        } elseif($skor >= 70) {
                                            $badge = 'primary';
                                            $text = 'Baik';
                                        } elseif($skor >= 55) {
                                            $badge = 'warning';
                                            $text = 'Cukup';
                                        } else {
                                            $badge = 'danger';
                                            $text = 'Kurang';
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">{{ $text }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('penilaian.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                                    <p class="text-muted mb-2">Belum ada data penilaian</p>
                                    <p class="text-muted small">Data akan muncul setelah tim penilai melakukan input</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PENILAIAN TERTINGGI DAN TERENDAH -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <i class="bi bi-trophy"></i> Penilaian Tertinggi Sepanjang Masa
            </div>
            <div class="card-body">
                @if($penilaianTertinggi)
                <div class="text-center">
                    <div class="display-1 text-success mb-3">🏆</div>
                    <h3>{{ $penilaianTertinggi->kelas->nama_kelas ?? '-' }}</h3>
                    <p class="mb-1">{{ $penilaianTertinggi->kelas->jurusan ?? '-' }}</p>
                    <h2 class="text-success">{{ number_format($penilaianTertinggi->total_skor, 2) }}</h2>
                    <p class="text-muted">
                        Oleh: {{ $penilaianTertinggi->user->name ?? '-' }}<br>
                        {{ \Carbon\Carbon::parse($penilaianTertinggi->tanggal_penilaian)->format('d F Y') }}
                    </p>
                </div>
                @else
                <p class="text-muted text-center py-4">Belum ada data</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-exclamation-triangle"></i> Penilaian Terendah Sepanjang Masa
            </div>
            <div class="card-body">
                @if($penilaianTerendah)
                <div class="text-center">
                    <div class="display-1 text-warning mb-3">⚠️</div>
                    <h3>{{ $penilaianTerendah->kelas->nama_kelas ?? '-' }}</h3>
                    <p class="mb-1">{{ $penilaianTerendah->kelas->jurusan ?? '-' }}</p>
                    <h2 class="text-warning">{{ number_format($penilaianTerendah->total_skor, 2) }}</h2>
                    <p class="text-muted">
                        Oleh: {{ $penilaianTerendah->user->name ?? '-' }}<br>
                        {{ \Carbon\Carbon::parse($penilaianTerendah->tanggal_penilaian)->format('d F Y') }}
                    </p>
                </div>
                @else
                <p class="text-muted text-center py-4">Belum ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- FOOTER DASHBOARD -->
<div class="row">
    <div class="col-md-12 text-center">
        <p class="text-muted small">
            <i class="bi bi-arrow-repeat"></i> Data diperbarui secara real-time |
            Terakhir: {{ now()->format('d/m/Y H:i:s') }}
        </p>
    </div>
</div>
@endsection

@push('scripts')
@if($grafikMingguan->count() > 0 || array_sum($kategoriNilai) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Grafik Mingguan
    @if($grafikMingguan->count() > 0)
    const ctx1 = document.getElementById('grafikMingguan').getContext('2d');
    const labels = {!! json_encode($grafikMingguan->map(function($item) {
        return 'Minggu ' . $item->minggu;
    })->reverse()->values()) !!};

    const data = {!! json_encode($grafikMingguan->pluck('rata_rata')->reverse()->values()) !!};

    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Rata-rata Skor',
                data: data,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
    @endif

    // Pie Chart Kategori
    @if(array_sum($kategoriNilai) > 0)
    const ctx2 = document.getElementById('pieChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Sangat Baik (≥85)', 'Baik (70-84)', 'Cukup (55-69)', 'Kurang (<55)'],
            datasets: [{
                data: [
                    {{ $kategoriNilai['sangat_baik'] }},
                    {{ $kategoriNilai['baik'] }},
                    {{ $kategoriNilai['cukup'] }},
                    {{ $kategoriNilai['kurang'] }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#007bff',
                    '#ffc107',
                    '#dc3545'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    @endif
});
</script>
@endif
@endpush
