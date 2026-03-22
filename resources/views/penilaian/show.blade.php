@extends('layouts.app')

@section('title', 'Detail Penilaian')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-file-text"></i> Detail Penilaian Kebersihan Kelas
                    </h5>
                    <div>
                        <a href="{{ route('penilaian.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        @if(Auth::user()->role == 'admin' || Auth::user()->id == $penilaian->user_id)
                        <a href="{{ route('penilaian.edit', $penilaian) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">

                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Tanggal Penilaian</th>
                                <td>: {{ \Carbon\Carbon::parse($penilaian->tanggal_penilaian)->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td>: {{ $penilaian->kelas->nama_kelas ?? '-' }} ({{ $penilaian->kelas->jurusan ?? '-' }})</td>
                            </tr>
                            <tr>
                                <th>Tahun Ajaran</th>
                                <td>: {{ $penilaian->kelas->tahun_ajaran ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Penilai</th>
                                <td>: {{ $penilaian->user->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Total Skor</th>
                                <td>:
                                    <strong class="text-primary">{{ number_format($penilaian->total_skor, 2) }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>:
                                    @php
                                        $skor = $penilaian->total_skor;
                                        if($skor >= 85) $status = 'Sangat Baik';
                                        elseif($skor >= 70) $status = 'Baik';
                                        elseif($skor >= 55) $status = 'Cukup';
                                        else $status = 'Kurang';
                                    @endphp
                                    <span class="badge bg-primary">{{ $status }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <h5 class="mt-4 mb-3">Detail Kriteria Penilaian</h5>

                <table class="table table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Kriteria</th>
                            <th>Bobot</th>
                            <th>Nilai</th>
                            <th>Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penilaian->detailPenilaian as $key => $detail)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $detail->kriteria->nama_kriteria ?? '-' }}</td>
                            <td class="text-center">{{ $detail->kriteria->bobot ?? 0 }}%</td>
                            <td class="text-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="badge {{ $i <= $detail->nilai ? 'bg-primary' : 'bg-secondary' }} me-1">{{ $i }}</span>
                                @endfor
                            </td>
                            <td class="text-center">
                                {{ number_format($detail->nilai * ($detail->kriteria->bobot ?? 0) / 100, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="4" class="text-end">Total Skor</th>
                            <th class="text-center">{{ number_format($penilaian->total_skor, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>

                @if($penilaian->foto_bukti)
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h5>Foto Bukti</h5>
                        <img src="{{ asset('storage/'.$penilaian->foto_bukti) }}"
                             alt="Foto Bukti"
                             class="img-fluid rounded"
                             style="max-height: 400px;">
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
