@extends('layouts.app')

@section('title', 'Tambah Kelas Baru')

@section('breadcrumb')
<li class="breadcrumb-item">Tambah Kelas</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle"></i> Form Tambah Kelas Baru
                    </h5>
                    <a href="{{ route('kelas.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">

                <!-- TAMPILKAN ERROR VALIDASI -->
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <h6 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Terdapat Kesalahan:</h6>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- FORM TAMBAH KELAS -->
                <form action="{{ route('kelas.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nama_kelas" class="form-label">
                                Nama Kelas <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nama_kelas') is-invalid @enderror"
                                   id="nama_kelas"
                                   name="nama_kelas"
                                   value="{{ old('nama_kelas') }}"
                                   placeholder="Contoh: X RPL 1"
                                   required>
                            @error('nama_kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Masukkan nama kelas lengkap dengan tingkatan dan jurusan</small>
                        </div>

                        <div class="col-md-6">
                            <label for="jurusan" class="form-label">
                                Jurusan <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('jurusan') is-invalid @enderror"
                                    id="jurusan"
                                    name="jurusan"
                                    required>
                                <option value="">-- Pilih Jurusan --</option>
                                <option value="RPL" {{ old('jurusan') == 'RPL' ? 'selected' : '' }}>RPL (Rekayasa Perangkat Lunak)</option>
                                <option value="TKJ" {{ old('jurusan') == 'TKJ' ? 'selected' : '' }}>TKJ (Teknik Komputer Jaringan)</option>
                                <option value="MM" {{ old('jurusan') == 'MM' ? 'selected' : '' }}>MM (Multimedia)</option>
                                <option value="AKL" {{ old('jurusan') == 'AKL' ? 'selected' : '' }}>AKL (Akuntansi)</option>
                                <option value="OTKP" {{ old('jurusan') == 'OTKP' ? 'selected' : '' }}>OTKP (Otomatisasi Tata Kelola Perkantoran)</option>
                                <option value="TB" {{ old('jurusan') == 'TB' ? 'selected' : '' }}>TB (Tata Boga)</option>
                                <option value="TBSM" {{ old('jurusan') == 'TBSM' ? 'selected' : '' }}>TBSM (Teknik Bisnis Sepeda Motor)</option>
                            </select>
                            @error('jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="tahun_ajaran" class="form-label">
                                Tahun Ajaran <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                   id="tahun_ajaran"
                                   name="tahun_ajaran"
                                   value="{{ old('tahun_ajaran', '2024/2025') }}"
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
                                <i class="bi bi-save"></i> Simpan Data
                            </button>
                            <button type="reset" class="btn btn-warning">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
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
