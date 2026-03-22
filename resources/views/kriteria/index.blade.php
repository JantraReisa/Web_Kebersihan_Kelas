@extends('layouts.app')

@section('title', 'Data Kriteria Penilaian')

@section('breadcrumb')
<li class="breadcrumb-item">Data Kriteria</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-list-check"></i> Data Kriteria Penilaian Kebersihan
                    </h5>
                    <a href="{{ route('kriteria.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus"></i> Tambah Kriteria Baru
                    </a>
                </div>
            </div>
            <div class="card-body">

                <!-- NOTIFIKASI -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- TABEL KRITERIA (BUKAN KELAS) -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">No</th>
                                <th width="50%">Nama Kriteria</th>
                                <th width="15%">Bobot (%)</th>
                                <th width="30%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kriteria as $key => $item)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td>{{ $item->nama_kriteria }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $item->bobot }}%</span>
                                </td>
                                <td>
                                    <!-- Untuk tombol edit -->
                                    <a href="{{ route('kriteria.edit', $item) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <!-- Untuk form hapus -->
                                    <form action="{{ route('kriteria.destroy', $item) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-list-check fs-1 d-block mb-2"></i>
                                    Belum ada data kriteria.
                                    <a href="{{ route('kriteria.create') }}" class="text-decoration-none">
                                        Tambah kriteria baru
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- INFORMASI TOTAL BOBOT -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        @php
                        $totalBobot = $kriteria->sum('bobot');
                        @endphp
                        <div class="alert {{ $totalBobot == 100 ? 'alert-success' : 'alert-warning' }}">
                            <strong>Total Bobot:</strong> {{ $totalBobot }}%
                            @if($totalBobot == 100)
                            <i class="bi bi-check-circle text-success"></i> (Sudah 100%)
                            @else
                            <i class="bi bi-exclamation-triangle text-warning"></i> (Belum 100%, idealnya total bobot =
                            100%)
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
