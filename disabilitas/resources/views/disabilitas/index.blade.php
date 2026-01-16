@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-users me-2"></i>Data Disabilitas Publik
                    </h4>
                    <span class="badge bg-light text-dark fs-6">{{ $data->total() }} Data</span>
                </div>

                <div class="card-body">
                    <!-- Form Pencarian -->
                    <form method="GET" class="mb-4">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" name="search" placeholder="Cari nama atau jenis disabilitas..."
                                class="form-control" value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search me-1"></i>Cari
                            </button>
                            @if(request('search'))
                            <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                            @endif
                        </div>
                    </form>

                    <!-- Tabel Responsive -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="80" class="text-center">Foto</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jenis Disabilitas</th>
                                    <th width="120" class="text-center">Tingkat</th>
                                    <th width="100" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $item)
                                <tr>
                                    <td class="text-center">
                                        @if($item->foto)
                                        <img src="{{ asset('storage/'.$item->foto) }}"
                                            class="rounded-circle border" width="50" height="50"
                                            style="object-fit: cover;" alt="Foto">
                                        @else
                                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px;">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->nama_lengkap }}</div>
                                    </td>
                                    <td>{{ $item->jenis_disabilitas }}</td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-{{ 
                                                $item->tingkat_disabilitas == 'Ringan' ? 'success' : 
                                                ($item->tingkat_disabilitas == 'Sedang' ? 'warning' : 'danger') 
                                            }}">
                                            {{ $item->tingkat_disabilitas }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.show', $item->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-search fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">Data tidak ditemukan</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($data->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table th {
        border-top: none;
    }

    .rounded-circle {
        object-fit: cover;
    }
</style>
@endsection