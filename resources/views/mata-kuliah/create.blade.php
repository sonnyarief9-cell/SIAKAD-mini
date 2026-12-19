@extends('layouts.app')
@section('content')<h1>Tambah Mata Kuliah</h1>
<form method="POST" action="{{ route('mata-kuliah.store') }}">@csrf
<label>Kode<input name="kode" value="{{ old('kode') }}" required></label><label>Nama<input name="nama" value="{{ old('nama') }}" required></label>
<label>SKS<input name="sks" type="number" value="{{ old('sks') }}" required></label><label>Semester<input name="semester" value="{{ old('semester') }}" required></label>
<label>Deskripsi<textarea name="deskripsi">{{ old('deskripsi') }}</textarea></label><button>Simpan</button></form>
@endsection
