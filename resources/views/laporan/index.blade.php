@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Laporan Penilaian Kebersihan Kelas</h5>
                <div>
                    <a href="{{ route('laporan.export-pdf') }}" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-pdf"></i> Export PDF
                    </a>
                    <a href="{{ route('laporan.export-excel') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-file-excel"></i> Export Excel
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Form -->
                <form method="GET" class="row mb-4">
                    <div class="col-md-3">
                        <select name="kelas_id" class="form-control">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}" placeholder="Tanggal Mulai">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}" placeholder="Tanggal Selesai">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>

                <!-- Tabel Laporan -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kelas</th>
                            <th>Penilai</th>
                            <th>Total Skor</th>
                            <th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penilaian as $key => $p)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $p->tanggal_penilaian }}</td>
                            <td>{{ $p->kelas->nama_kelas }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td>{{ number_format($p->total_skor, 2) }}</td>
                            <td>
                                @if($p->foto_bukti)
                                <a href="{{ asset('storage/'.$p->foto_bukti) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="bi bi-image"></i> Lihat
                                </a>
                                @else
                                <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
