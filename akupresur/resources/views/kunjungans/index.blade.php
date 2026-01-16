@extends('layouts.app')

@section('title', 'Daftar Kunjungan')

@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Kunjungan - {{ $pasien->nama }}</h1>

    <!-- Tombol untuk menambahkan kunjungan baru -->
    <a href="{{ route('kunjungans.create', $pasien->id) }}" class="btn btn-primary mb-3">Tambah Kunjungan Baru</a>

    <!-- Tabel daftar kunjungan -->
    @if ($kunjungans->isEmpty())
    <p>Belum ada data kunjungan untuk pasien ini.</p>
    @else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Kunjungan</th>
                <th>Detak Jantung</th>
                <th>Tekanan Darah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kunjungans as $index => $kunjungan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d F Y') }}</td>
                <td>{{ $kunjungan->detak_jantung }}</td>
                <td>{{ $kunjungan->tekanan_darah }}</td>
                <td>
                    <!-- Tombol Edit -->
                    <a href="{{ route('kunjungans.edit', [$pasien->id, $kunjungan->id]) }}" class="btn btn-info btn-sm">Edit</a>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('kunjungans.destroy', [$pasien->id, $kunjungan->id]) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kunjungan ini?')">Hapus</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Tombol kembali -->
    <a href="{{ route('pasiens.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar Pasien</a>
</div>
@endsection