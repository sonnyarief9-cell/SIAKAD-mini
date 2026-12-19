<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $mataKuliahs = MataKuliah::when($request->q, fn($q) => $q->where('nama', 'like', '%'.$request->q.'%')->orWhere('kode', 'like', '%'.$request->q.'%'))
            ->latest()->paginate(10)->withQueryString();
        return view('mata-kuliah.index', compact('mataKuliahs'));
    }
    public function create() { return view('mata-kuliah.create'); }
    public function store(Request $request)
    {
        $data = $request->validate(['kode'=>'required|max:20|unique:mata_kuliahs,kode','nama'=>'required|max:100','sks'=>'required|integer|min:1|max:6','semester'=>'required|max:10','deskripsi'=>'nullable']);
        MataKuliah::create($data);
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }
    public function show(MataKuliah $mata_kuliah) { return view('mata-kuliah.show', ['mataKuliah'=>$mata_kuliah]); }
    public function edit(MataKuliah $mata_kuliah) { return view('mata-kuliah.edit', ['mataKuliah'=>$mata_kuliah]); }
    public function update(Request $request, MataKuliah $mata_kuliah)
    {
        $data = $request->validate(['kode'=>'required|max:20|unique:mata_kuliahs,kode,'.$mata_kuliah->id,'nama'=>'required|max:100','sks'=>'required|integer|min:1|max:6','semester'=>'required|max:10','deskripsi'=>'nullable']);
        $mata_kuliah->update($data);
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }
    public function destroy(MataKuliah $mata_kuliah)
    {
        $mata_kuliah->delete();
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
