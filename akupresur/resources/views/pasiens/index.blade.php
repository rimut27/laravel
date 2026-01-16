@extends('layouts.app')

@section('title', 'Daftar Pasien')

@section('content')
<h1>Daftar Pasien</h1>
<a href="{{ route('pasiens.create') }}" class="btn btn-primary mb-3">Tambah Pasien</a>

<div class="mb-3">
    <!-- Formulir Pencarian -->
    <form action="{{ route('pasiens.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari nama pasien..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>
</div>
<table class="table table-bordered ">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pasiens as $pasien)
        <tr>
            <td>{{ $pasien->nama }}</td>
            <td>{{ $pasien->umur }}</td>
            <td>{{ $pasien->jenis_kelamin }}</td>
            <td>{{ $pasien->alamat }}</td>
            <td>{{ $pasien->no_telepon }}</td>
            <td>
                <a href="{{ route('kunjungans.index', $pasien->id) }}" class="btn btn-info btn-sm">Lihat Kunjungan</a>
                <!-- Tombol Edit -->
                <a href="{{ route('pasiens.edit', $pasien->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <!-- Tombol Hapus -->
                <form action="{{ route('pasiens.destroy', $pasien->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data pasien ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection