<?php

namespace App\Http\Controllers;

use App\Models\Disabilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class DisabilitasController extends Controller
{
    public function index(Request $request)
    {
        $query = Disabilitas::query();

        if ($request->search) {
            $query->where('nama_lengkap', 'like', "%{$request->search}%")
                ->orWhere('jenis_disabilitas', 'like', "%{$request->search}%");
        }

        if ($request->jenis_disabilitas) {
            $query->where('jenis_disabilitas', $request->jenis_disabilitas);
        }

        $data = $query->paginate(10);
        return view('disabilitas.index', compact('data'));
    }

    public function create()
    {
        return view('disabilitas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'jenis_disabilitas' => 'required',
            'tingkat_disabilitas' => 'required|in:Ringan,Sedang,Berat',
            'pendidikan_pekerjaan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_disabilitas', 'public');
        }

        Disabilitas::create($validated);

        return redirect()->route('disabilitas.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function admin(Request $request)
    {
        $query = Disabilitas::query();

        if ($request->search) {
            $query->where('nama_lengkap', 'like', "%{$request->search}%")
                ->orWhere('jenis_disabilitas', 'like', "%{$request->search}%");
        }

        if ($request->jenis_disabilitas) {
            $query->where('jenis_disabilitas', $request->jenis_disabilitas);
        }

        $data = $query->paginate(10);
        return view('admin.index', compact('data'));
    }

    public function edit($id)
    {
        $data = Disabilitas::findOrFail($id);
        return view('admin.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Disabilitas::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'jenis_disabilitas' => 'required',
            'tingkat_disabilitas' => 'required',
            'pendidikan_pekerjaan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($data->foto && Storage::disk('public')->exists($data->foto)) {
                Storage::disk('public')->delete($data->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto_disabilitas', 'public');
        }

        $data->update($validated);

        return redirect()->route('admin.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $data = Disabilitas::findOrFail($id);

        if ($data->foto && Storage::disk('public')->exists($data->foto)) {
            Storage::disk('public')->delete($data->foto);
        }

        $data->delete();

        return redirect()->route('admin.index')->with('success', 'Data berhasil dihapus');
    }
    public function show($id)
    {
        $data = Disabilitas::findOrFail($id);
        return view('admin.show', compact('data'));
    }
}
