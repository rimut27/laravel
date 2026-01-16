@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Detail Data Disabilitas</h4>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Kolom Kiri -->
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Nama Lengkap</th>
                            <td>{{ $data->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $data->jenis_kelamin }}</td>
                        </tr>
                        <tr>
                            <th>Tempat, Tanggal Lahir</th>
                            <td>{{ $data->tempat_lahir }}, {{ \Carbon\Carbon::parse($data->tanggal_lahir)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $data->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Disabilitas</th>
                            <td>{{ $data->jenis_disabilitas }}</td>
                        </tr>
                        <tr>
                            <th>Tingkat Disabilitas</th>
                            <td>{{ $data->tingkat_disabilitas }}</td>
                        </tr>
                        <tr>
                            <th>Pendidikan & Pekerjaan</th>
                            <td>{{ $data->pendidikan_pekerjaan }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Kolom Kanan (Foto) -->
                <div class="col-md-4 text-center">
                    @if($data->foto)
                    <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto" class="img-fluid rounded border" style="max-height: 250px;">
                    @else
                    <div class="bg-light border rounded p-5">
                        <i class="fas fa-user-slash fa-3x text-muted"></i>
                        <p class="mt-2 mb-0 text-muted">Tidak ada foto</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tombol Kembali -->
            <div class="d-flex justify-content-end mt-4">
                <button onclick="window.history.back()" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </button>
            </div>
        </div>
    </div>
</div>
@endsection