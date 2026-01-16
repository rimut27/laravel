@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin
        </h2>
        <a href="{{ route('disabilitas.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-1"></i>Tambah Baru
        </a>
    </div>

    <!-- Card Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="search" placeholder="Cari nama atau jenis disabilitas..." 
                           class="form-control" value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="80" class="text-center">Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Disabilitas</th>
                            <th width="120" class="text-center">Tingkat</th>
                            <th>Alamat</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <!-- Foto -->
                            <td class="text-center">
                                @if($item->foto)
                                    <img src="{{ asset('storage/'.$item->foto) }}" 
                                         class="rounded-circle border" width="45" height="45" style="object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center text-white" 
                                         style="width: 45px; height: 45px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                            </td>

                            <!-- Nama -->
                            <td>
                                <div class="fw-semibold">{{ $item->nama_lengkap }}</div>
                            </td>

                            <!-- Jenis -->
                            <td>{{ $item->jenis_disabilitas }}</td>

                            <!-- Tingkat -->
                            <td class="text-center">
                                <span class="badge rounded-pill bg-{{
                                    $item->tingkat_disabilitas == 'Ringan' ? 'success' :
                                    ($item->tingkat_disabilitas == 'Sedang' ? 'warning' : 'danger')
                                }}">
                                    {{ $item->tingkat_disabilitas }}
                                </span>
                            </td>

                            <!-- Alamat -->
                            <td>
                                <small class="text-muted d-inline-block text-truncate" style="max-width: 200px;">
                                    {{ $item->alamat }}
                                </small>
                            </td>

                            <!-- Aksi -->
                            <td class="text-center">
                                <a href="{{ route('admin.show', $item->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"> show</i>
                                </a>
                                <a href="{{ route('admin.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit">edit</i>
                                </a>

                                <form action="{{ route('admin.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash">hapus</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">Tidak ada data ditemukan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($data->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection