{{-- resources/views/kelas/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>Detail Kelas</h2>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                Informasi Kelas
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Nama Kelas</th>
                        <td>{{ $kelas->nama_kelas }}</td>
                    </tr>
                    <tr>
                        <th>Wali Kelas</th>
                        <td>{{ $kelas->wali_kelas }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Ajaran</th>
                        <td>{{ $kelas->tahun_ajaran }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>
                            @if($kelas->created_at)
                                {{ $kelas->created_at->format('d/m/Y H:i') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Diperbarui Pada</th>
                        <td>
                            @if($kelas->updated_at)
                                {{ $kelas->updated_at->format('d/m/Y H:i') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <div class="mt-3">
                    <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('kelas.edit', $kelas->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="bi bi-clock-history"></i> Riwayat Penilaian
            </div>
            <div class="card-body">
                @if($kelas->penilaian && $kelas->penilaian->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Skor</th>
                                    <th>Penilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kelas->penilaian as $p)
                                <tr>
                                    <td>{{ $p->tanggal_penilaian }}</td>
                                    <td>
                                        <span class="badge bg-{{ $p->total_skor >= 80 ? 'success' : ($p->total_skor >= 60 ? 'warning' : 'danger') }}">
                                            {{ number_format($p->total_skor, 2) }}
                                        </span>
                                    </td>
                                    <td>{{ $p->user->name ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">
                        <i class="bi bi-info-circle"></i> Belum ada penilaian untuk kelas ini
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
