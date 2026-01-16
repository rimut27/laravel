<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);
        $kunjungans = $pasien->kunjungans;
        return view('kunjungans.index', compact('pasien', 'kunjungans'));
    }

    public function create($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);
        return view('kunjungans.create', compact('pasien'));
    }

    public function store(Request $request, $pasienId)
    {
        $request->validate([
            'tanggal_kunjungan' => 'required|date',
            'detak_jantung' => 'required',
            'tekanan_darah'=> 'required',
        ]);

        $pasien = Pasien::findOrFail($pasienId);
        $pasien->kunjungans()->create($request->all());
        return redirect()->route('kunjungans.index', $pasienId);
    }

    // Menampilkan form edit kunjungan
public function edit($pasienId, $kunjunganId)
{
    $pasien = Pasien::findOrFail($pasienId);
    $kunjungan = $pasien->kunjungans()->findOrFail($kunjunganId);

    return view('kunjungans.edit', compact('pasien', 'kunjungan'));
}

// Memproses data yang diupdate
public function update(Request $request, $pasienId, $kunjunganId)
{
    $request->validate([
        'tanggal_kunjungan' => 'required|date',
        'detak_jantung' => 'required|string',
        'tekanan_darah' => 'required|string',
    ]);

    $pasien = Pasien::findOrFail($pasienId);
    $kunjungan = $pasien->kunjungans()->findOrFail($kunjunganId);

    $kunjungan->update([
        'tanggal_kunjungan' => $request->tanggal_kunjungan,
        'detak_jantung' => $request->detak_jantung,
        'tekanan_darah' => $request->tekanan_darah,
    ]);

    return redirect()->route('kunjungans.index', $pasienId)
                     ->with('success', 'Data kunjungan berhasil diupdate.');
}
// Menghapus data kunjungan
public function destroy($pasienId, $kunjunganId)
{
    $pasien = Pasien::findOrFail($pasienId);
    $kunjungan = $pasien->kunjungans()->findOrFail($kunjunganId);

    $kunjungan->delete();

    return redirect()->route('kunjungans.index', $pasienId)
                     ->with('success', 'Data kunjungan berhasil dihapus.');
}


}

