@extends('layouts.app')
@section('content')<h1>Edit Mata Kuliah</h1>
<form method="POST" action="{{ route('mata-kuliah.update',$mataKuliah) }}">@csrf @method('PUT')
<label>Kode<input name="kode" value="{{ old('kode',$mataKuliah->kode) }}" required></label><label>Nama<input name="nama" value="{{ old('nama',$mataKuliah->nama) }}" required></label>
<label>SKS<input name="sks" type="number" value="{{ old('sks',$mataKuliah->sks) }}" required></label><label>Semester<input name="semester" value="{{ old('semester',$mataKuliah->semester) }}" required></label>
<label>Deskripsi<textarea name="deskripsi">{{ old('deskripsi',$mataKuliah->deskripsi) }}</textarea></label><button>Simpan</button></form>
@endsection
