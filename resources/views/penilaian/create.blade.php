@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Form Input Penilaian Kebersihan Kelas</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="kelas_id" class="form-label">Kelas</label>
                            <select name="kelas_id" id="kelas_id" class="form-control" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_penilaian" class="form-label">Tanggal Penilaian</label>
                            <input type="date" name="tanggal_penilaian" id="tanggal_penilaian" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="foto_bukti" class="form-label">Foto Bukti</label>
                            <input type="file" name="foto_bukti" id="foto_bukti" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG (Max: 2MB)</small>
                        </div>
                    </div>

                    <h5 class="mt-4 mb-3">Kriteria Penilaian</h5>

                    @foreach($kriteria as $k)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ $k->nama_kriteria }} (Bobot: {{ $k->bobot }}%)</label>
                        </div>
                        <div class="col-md-6">
                            <select name="nilai[{{ $k->id }}]" class="form-control" required>
                                <option value="">Pilih Nilai</option>
                                <option value="1">1 - Sangat Kurang</option>
                                <option value="2">2 - Kurang</option>
                                <option value="3">3 - Cukup</option>
                                <option value="4">4 - Baik</option>
                                <option value="5">5 - Sangat Baik</option>
                            </select>
                        </div>
                    </div>
                    @endforeach

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Penilaian
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
