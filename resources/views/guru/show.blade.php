@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('guru.kelas.index') }}">Data Kelas</a></li>
<li class="breadcrumb-item active">Detail Kelas</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-building text-primary"></i> Detail Kelas: {{ $kelas->nama_kelas }}
                </h2>
                <p class="text-muted">
                    {{ $kelas->jurusan }} | Tahun Ajaran {{ $kelas->tahun_ajaran }}
                </p>
            </div>
            <div>
                <a href="{{ route('guru.kelas.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('laporan.index') }}?kelas_id={{ $kelas->id }}" class="btn btn-success">
                    <i class="bi bi-file-text"></i> Lihat Laporan Kelas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- STATISTIK KELAS -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Penilaian</h6>
                <h2 class="display-6">{{ $totalPenilaian }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="text-white-50">Rata-rata Skor</h6>
                <h2 class="display-6">{{ number_format($rataRata, 2) }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="text-white-50">Skor Tertinggi</h6>
                <h2 class="display-6">{{ number_format($kelas->penilaian->max('total_skor') ?? 0, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- RIWAYAT PENILAIAN KELAS -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history"></i> Riwayat Penilaian {{ $kelas->nama_kelas }}
                </h5>
            </div>
            <div class="card-body">
                @if($kelas->penilaian->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>Tanggal</th>
                                <th>Penilai</th>
                                <th>Skor</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelas->penilaian as $penilaian)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($penilaian->tanggal_penilaian)->format('d/m/Y') }}</td>
                                <td>{{ $penilaian->user->name ?? '-' }}</td>
                                <td><strong>{{ number_format($penilaian->total_skor, 2) }}</strong></td>
                                <td>
                                    @php
                                        $skor = $penilaian->total_skor;
                                        if($skor >= 85) $badge = 'success';
                                        elseif($skor >= 70) $badge = 'primary';
                                        elseif($skor >= 55) $badge = 'warning';
                                        else $badge = 'danger';
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">
                                        {{ $skor >= 85 ? 'Sangat Baik' : ($skor >= 70 ? 'Baik' : ($skor >= 55 ? 'Cukup' : 'Kurang')) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('penilaian.show', $penilaian) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info text-center py-4">
                    <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                    <p class="mb-0">Belum ada data penilaian untuk kelas ini.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
