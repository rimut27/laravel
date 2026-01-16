@extends('layouts.app')

@section('title', 'Edit Kunjungan')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Kunjungan - {{ $pasien->nama }}</h1>

    <!-- Menampilkan error validasi -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form edit kunjungan -->
    <form action="{{ route('kunjungans.update', [$pasien->id, $kunjungan->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
            <input type="date" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan) }}" required>
        </div>
        <div class="mb-3">
            <label for="detak_jantung" class="form-label">Detak Jantung</label>
            <textarea class="form-control" id="detak_jantung" name="detak_jantung" rows="2" required>{{ old('detak_jantung', $kunjungan->detak_jantung) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="tekanan_darah" class="form-label">Tekanan Darah</label>
            <textarea class="form-control" id="tekanan_darah" name="tekanan_darah" rows="2" required>{{ old('tekanan_darah', $kunjungan->tekanan_darah) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('kunjungans.index', $pasien->id) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
