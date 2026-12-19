@extends('layouts.app')
@section('content')
<h1>Edit Mahasiswa</h1>
<form method="POST" action="{{ route('mahasiswa.update',$mahasiswa) }}" enctype="multipart/form-data">@csrf @method('PUT')
<label>NIM<input name="nim" value="{{ old('nim',$mahasiswa->nim) }}" required></label><label>Nama<input name="nama" value="{{ old('nama',$mahasiswa->nama) }}" required></label>
<label>Program Studi<input name="program_studi" value="{{ old('program_studi',$mahasiswa->program_studi) }}" required></label><label>Angkatan<input name="angkatan" value="{{ old('angkatan',$mahasiswa->angkatan) }}" required></label>
<label>Alamat<textarea name="alamat">{{ old('alamat',$mahasiswa->alamat) }}</textarea></label><label>Ganti Foto<input type="file" name="foto" accept="image/*"></label><button>Simpan</button>
</form>
@endsection
