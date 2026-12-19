<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswas = Mahasiswa::query()
            ->when($request->q, fn($q) => $q->where('nama', 'like', '%'.$request->q.'%')->orWhere('nim', 'like', '%'.$request->q.'%'))
            ->latest()->paginate(10)->withQueryString();
        return view('mahasiswa.index', compact('mahasiswas'));
    }
    public function create() { return view('mahasiswa.create'); }
    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|max:20|unique:mahasiswas,nim', 'nama' => 'required|max:100',
            'program_studi' => 'required|max:100', 'angkatan' => 'required|digits:4',
            'alamat' => 'nullable', 'foto' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('foto')) $data['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        Mahasiswa::create($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }
    public function show(Mahasiswa $mahasiswa) { return view('mahasiswa.show', compact('mahasiswa')); }
    public function edit(Mahasiswa $mahasiswa) { return view('mahasiswa.edit', compact('mahasiswa')); }
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nim' => 'required|max:20|unique:mahasiswas,nim,'.$mahasiswa->id, 'nama' => 'required|max:100',
            'program_studi' => 'required|max:100', 'angkatan' => 'required|digits:4',
            'alamat' => 'nullable', 'foto' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
            $data['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }
        $mahasiswa->update($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil diperbarui.');
    }
    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }
}
