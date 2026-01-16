@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>Form Pendaftaran Disabilitas
                    </h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('disabilitas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="row">
                            <!-- Jenis Kelamin -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            
                            <!-- Tempat Lahir -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota/Kabupaten" required>
                            </div>
                            <!-- Tanggal Lahir -->
                            <div class=" mb-3">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Jenis Disabilitas -->
                            <div class="col-md-6 mb-3"> 
                                <label class="form-label fw-bold">Jenis Disabilitas</label>
                                <select name="jenis_disabilitas" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih --</option>
                                    <option value="Tuna Netra">Tuna Netra</option>
                                    <option value="Tuna Rungu">Tuna Rungu</option>
                                    <option value="Tuna Daksa">Tuna Daksa</option>
                                    <option value="Tuna Grahita">Tuna Grahita</option>
                                    <option value="Tuna Wicara">Tuna Wicara</option>
                                    <option value="Disabilitas Ganda">Disabilitas Ganda</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <!-- Tingkat Disabilitas -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tingkat Disabilitas</label>
                                <select name="tingkat_disabilitas" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih --</option>
                                    <option value="Ringan">Ringan</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Berat">Berat</option>
                                </select>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Jl. Nama Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten" required></textarea>
                        </div>

                        <div class="row">
                            <!-- Alat Bantu -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Alat Bantu (opsional)</label>
                                <input type="text" name="alat_bantu" class="form-control" placeholder="Contoh: Kursi Roda, Tongkat">
                            </div>

                            <!-- Pendidikan/Pekerjaan -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Pendidikan / Pekerjaan</label>
                                <input type="text" name="pendidikan_pekerjaan" class="form-control" placeholder="Contoh: SMA / Wiraswasta" required>
                            </div>
                        </div>

                        <!-- Keterangan Tambahan -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan Tambahan (opsional)</label>
                            <textarea name="keterangan_tambahan" class="form-control" rows="3" placeholder="Penjelasan singkat mengenai kondisi atau kebutuhan khusus"></textarea>
                        </div>

                        <!-- Upload Foto -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Foto (opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, JPEG. Maksimal 2 MB.</div>
                        </div>

                        <!-- Tombol -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection