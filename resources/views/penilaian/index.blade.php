@extends('layouts.app')

@section('title', 'Data Penilaian')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-clipboard-data"></i> Data Penilaian Kebersihan Kelas
                    </h5>
                    @if(in_array(Auth::user()->role, ['admin', 'tim_penilai']))
                    <a href="{{ route('penilaian.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus"></i> Input Penilaian Baru
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body">

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kelas</th>
                                <th>Penilai</th>
                                <th>Total Skor</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penilaian as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_penilaian)->format('d/m/Y') }}</td>
                                <td>
                                    {{ $item->kelas->nama_kelas ?? '-' }}
                                    <br><small class="text-muted">{{ $item->kelas->jurusan ?? '-' }}</small>
                                </td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td class="text-center">
                                    <strong>{{ number_format($item->total_skor, 2) }}</strong>
                                </td>
                                <td>
                                    @php
                                        $skor = $item->total_skor;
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
                                    <a href="{{ route('penilaian.show', $item) }}"
                                       class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(Auth::user()->role == 'admin' || Auth::user()->id == $item->user_id)
                                    <a href="{{ route('penilaian.edit', $item) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('penilaian.destroy', $item) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    <p>Belum ada data penilaian.</p>
                                    @if(in_array(Auth::user()->role, ['admin', 'tim_penilai']))
                                    <a href="{{ route('penilaian.create') }}" class="btn btn-primary">
                                        <i class="bi bi-plus"></i> Input Penilaian Pertama
                                    </a>
                                    @endif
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
@endsection
