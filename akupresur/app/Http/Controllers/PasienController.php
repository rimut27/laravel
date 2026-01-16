<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search'); // Ambil input pencarian

    $pasiens = Pasien::query()
        ->when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%');
        })
        ->orderBy('nama', 'asc') // Optional: Urutkan berdasarkan nama
        ->get();

    return view('pasiens.index', compact('pasiens'));
}

    public function create()
    {
        return view('pasiens.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'umur' => 'required',
            'alamat' => 'required',
            'no_telepon' => 'required',
        ]);

        Pasien::create($request->all());
        return redirect()->route('pasiens.index');
    }
    // Menampilkan form edit pasien
    public function edit($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);
        return view('pasiens.edit', compact('pasien'));
    }

    // Memproses update data pasien
    public function update(Request $request, $pasienId)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
        ]);

        $pasien = Pasien::findOrFail($pasienId);

        $pasien->update([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
        ]);

        return redirect()->route('pasiens.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function destroy($pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);

        // Menghapus data pasien
        $pasien->delete();

        return redirect()->route('pasiens.index')->with('success', 'Data pasien berhasil dihapus.');
    }
}
