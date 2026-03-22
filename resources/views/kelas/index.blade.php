@extends('layouts.app')

@section('title', 'Data Kelas')

@section('breadcrumb')
<li class="breadcrumb-item">Data Kelas</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-building"></i> Data Kelas SMKN 1 Maja
                    </h5>
                    <a href="{{ route('kelas.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus"></i> Tambah Kelas Baru
                    </a>
                </div>
            </div>
            <div class="card-body">

                <!-- NOTIFIKASI SUKSES -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- NOTIFIKASI ERROR -->
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- TABEL DATA KELAS -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">No</th>
                                <th width="30%">Nama Kelas</th>
                                <th width="25%">Jurusan</th>
                                <th width="20%">Tahun Ajaran</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelas as $key => $item)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td>{{ $item->nama_kelas }}</td>
                                <td>{{ $item->jurusan }}</td>
                                <td>{{ $item->tahun_ajaran }}</td>
                                <td>
                                    <a href="{{ route('kelas.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('kelas.destroy', $item->id) }}" method="POST"
                                        class="d-inline delete-form" data-nama-kelas="{{ $item->nama_kelas }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm btn-delete">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-building fs-1 d-block mb-2"></i>
                                    Belum ada data kelas.
                                    <a href="{{ route('kelas.create') }}" class="text-decoration-none">
                                        Tambah kelas baru
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- INFORMASI JUMLAH DATA -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <small class="text-muted">
                            Total data: {{ $kelas->count() }} kelas
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pilih semua tombol hapus
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            // Ambil form terkait
            const form = this.closest('form');
            const namaKelas = form.dataset.namaKelas || 'kelas ini';

            // Tampilkan konfirmasi dengan SweetAlert (opsional)
            if (confirm(`Apakah Anda yakin ingin menghapus ${namaKelas}?\nData yang dihapus tidak dapat dikembalikan!`)) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
