@extends('layouts.app')
@section('content')
<h1>Tambah Mahasiswa</h1>
<form method="POST" action="{{ route('mahasiswa.store') }}" enctype="multipart/form-data">@csrf
<label>NIM<input name="nim" value="{{ old('nim') }}" required></label><label>Nama<input name="nama" value="{{ old('nama') }}" required></label>
<label>Program Studi<input name="program_studi" value="{{ old('program_studi') }}" required></label><label>Angkatan<input name="angkatan" value="{{ old('angkatan') }}" required></label>
<label>Alamat<textarea name="alamat">{{ old('alamat') }}</textarea></label><label>Foto<input type="file" name="foto" accept="image/*"></label><button>Simpan</button>
</form>
@endsection
