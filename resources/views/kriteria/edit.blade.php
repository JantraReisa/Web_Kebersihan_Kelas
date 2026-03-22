@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('breadcrumb')
<li class="breadcrumb-item">Edit Kriteria</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil"></i> Form Edit Kriteria Penilaian
                    </h5>
                    <a href="{{ route('kriteria.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- FORM EDIT KRITERIA - Gunakan $kriteria -->
                <form action="{{ route('kriteria.update', $kriteria) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="nama_kriteria" class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_kriteria') is-invalid @enderror"
                                   id="nama_kriteria"
                                   name="nama_kriteria"
                                   value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}"
                                   placeholder="Contoh: Kebersihan Lantai"
                                   required>
                            @error('nama_kriteria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="bobot" class="form-label">Bobot (%) <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('bobot') is-invalid @enderror"
                                   id="bobot"
                                   name="bobot"
                                   value="{{ old('bobot', $kriteria->bobot) }}"
                                   min="1"
                                   max="100"
                                   required>
                            @error('bobot')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Nilai 1-100</small>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Kriteria
                            </button>
                            <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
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
