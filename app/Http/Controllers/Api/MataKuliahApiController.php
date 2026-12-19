<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MataKuliahResource;
use App\Models\Krs;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahApiController extends Controller
{
    private function authorizeWrite(Request $request): void
    {
        if (! in_array($request->user()?->role, ['admin', 'dosen'], true)) abort(403);
    }
    private function json($data = null, string $message = 'OK', int $status = 200) {
        return response()->json(['success'=>true,'message'=>$message,'data'=>$data], $status);
    }
    public function index(Request $request)
    {
        $items = MataKuliah::when($request->q, fn($q)=>$q->where('nama','like','%'.$request->q.'%'))
            ->paginate((int)$request->get('per_page',10));
        $items->setCollection(collect(MataKuliahResource::collection($items->getCollection())->resolve()));
        return response()->json(['success'=>true,'message'=>'Daftar mata kuliah','data'=>$items]);
    }
    public function store(Request $request)
    {
        $this->authorizeWrite($request);
        $data=$request->validate(['kode'=>'required|max:20|unique:mata_kuliahs,kode','nama'=>'required|max:100','sks'=>'required|integer|min:1|max:6','semester'=>'required|max:10','deskripsi'=>'nullable']);
        return $this->json(MataKuliahResource::make(MataKuliah::create($data))->resolve(),'Mata kuliah dibuat',201);
    }
    public function show(MataKuliah $mataKuliah) { return $this->json(MataKuliahResource::make($mataKuliah)->resolve(),'Detail mata kuliah'); }
    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $this->authorizeWrite($request);
        $data=$request->validate(['kode'=>['required','max:20',Rule::unique('mata_kuliahs','kode')->ignore($mataKuliah->id)],'nama'=>'required|max:100','sks'=>'required|integer|min:1|max:6','semester'=>'required|max:10','deskripsi'=>'nullable']);
        $mataKuliah->update($data);
        return $this->json(MataKuliahResource::make($mataKuliah)->resolve(),'Mata kuliah diperbarui');
    }
    public function destroy(Request $request, MataKuliah $mataKuliah)
    {
        $this->authorizeWrite($request);
        $mataKuliah->delete();
        return $this->json(null,'Mata kuliah dihapus');
    }
    public function available(Request $request)
    {
        $request->validate(['kelas_id'=>'required|exists:kelas,id']);
        $kelas = \App\Models\Kelas::withCount('krs')->findOrFail($request->kelas_id);
        $available = $kelas->kapasitas > $kelas->krs_count;
        return $this->json(['kelas_id'=>$kelas->id,'kapasitas'=>$kelas->kapasitas,'terisi'=>$kelas->krs_count,'tersedia'=>$available],'Status kapasitas kelas');
    }
}
