@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-white text-center py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Data Disabilitas
                    </h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" 
                                   value="{{ old('nama_lengkap', $data->nama_lengkap) }}" required>
                        </div>

                        <div class="row">
                            <!-- Jenis Kelamin -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="Laki-laki" {{ $data->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ $data->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" 
                                       value="{{ old('tanggal_lahir', $data->tanggal_lahir) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Tempat Lahir -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" 
                                       value="{{ old('tempat_lahir', $data->tempat_lahir) }}" placeholder="Kota/Kabupaten" required>
                            </div>

                            <!-- Tingkat Disabilitas -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tingkat Disabilitas</label>
                                <select name="tingkat_disabilitas" class="form-select" required>
                                    <option value="Ringan"  {{ $data->tingkat_disabilitas == 'Ringan'  ? 'selected' : '' }}>Ringan</option>
                                    <option value="Sedang"  {{ $data->tingkat_disabilitas == 'Sedang'  ? 'selected' : '' }}>Sedang</option>
                                    <option value="Berat"   {{ $data->tingkat_disabilitas == 'Berat'   ? 'selected' : '' }}>Berat</option>
                                </select>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $data->alamat) }}</textarea>
                        </div>

                        <!-- Jenis Disabilitas -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Disabilitas</label>
                            <input type="text" name="jenis_disabilitas" class="form-control" 
                                   value="{{ old('jenis_disabilitas', $data->jenis_disabilitas) }}" required>
                        </div>

                        <!-- Pendidikan/Pekerjaan -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pendidikan / Pekerjaan</label>
                            <input type="text" name="pendidikan_pekerjaan" class="form-control" 
                                   value="{{ old('pendidikan_pekerjaan', $data->pendidikan_pekerjaan) }}" required>
                        </div>

                        <!-- Foto -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto</label>
                            @if($data->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto" 
                                         class="img-thumbnail rounded" width="150">
                                </div>
                            @endif
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fas fa-save me-1"></i>Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection