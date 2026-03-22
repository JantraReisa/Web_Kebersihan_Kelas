@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('breadcrumb')
<li class="breadcrumb-item">Edit Kelas</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil"></i> Form Edit Kelas
                    </h5>
                    <a href="{{ route('kelas.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">

                <!-- ERROR VALIDASI -->
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- FORM EDIT KELAS - PERBAIKI INI -->
                <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_kelas') is-invalid @enderror"
                                   id="nama_kelas"
                                   name="nama_kelas"
                                   value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                                   placeholder="Contoh: X RPL 1"
                                   required>
                            @error('nama_kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jurusan" class="form-label">Jurusan <span class="text-danger">*</span></label>
                            <select class="form-control @error('jurusan') is-invalid @enderror"
                                    id="jurusan"
                                    name="jurusan"
                                    required>
                                <option value="">-- Pilih Jurusan --</option>
                                <option value="RPL" {{ old('jurusan', $kelas->jurusan) == 'RPL' ? 'selected' : '' }}>RPL (Rekayasa Perangkat Lunak)</option>
                                <option value="TKJ" {{ old('jurusan', $kelas->jurusan) == 'TKJ' ? 'selected' : '' }}>TKJ (Teknik Komputer Jaringan)</option>
                                <option value="MM" {{ old('jurusan', $kelas->jurusan) == 'MM' ? 'selected' : '' }}>MM (Multimedia)</option>
                                <option value="AKL" {{ old('jurusan', $kelas->jurusan) == 'AKL' ? 'selected' : '' }}>AKL (Akuntansi)</option>
                                <option value="OTKP" {{ old('jurusan', $kelas->jurusan) == 'OTKP' ? 'selected' : '' }}>OTKP (Otomatisasi Tata Kelola Perkantoran)</option>
                                <option value="TB" {{ old('jurusan', $kelas->jurusan) == 'TB' ? 'selected' : '' }}>TB (Tata Boga)</option>
                                <option value="TBSM" {{ old('jurusan', $kelas->jurusan) == 'TBSM' ? 'selected' : '' }}>TBSM (Teknik Bisnis Sepeda Motor)</option>
                            </select>
                            @error('jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                   id="tahun_ajaran"
                                   name="tahun_ajaran"
                                   value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}"
                                   placeholder="Contoh: 2024/2025"
                                   required>
                            @error('tahun_ajaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Data
                            </button>
                            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x"></i> Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
