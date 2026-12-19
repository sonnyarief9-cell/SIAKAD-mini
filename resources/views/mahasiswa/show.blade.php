@extends('layouts.app')
@section('content')
<h1>Detail Mahasiswa</h1>
<p>NIM: {{ $mahasiswa->nim }}</p><p>Nama: {{ $mahasiswa->nama }}</p><p>Program Studi: {{ $mahasiswa->program_studi }}</p><p>Angkatan: {{ $mahasiswa->angkatan }}</p><p>Alamat: {{ $mahasiswa->alamat }}</p>
@if($mahasiswa->foto)<img src="{{ asset('storage/'.$mahasiswa->foto) }}" style="max-width:200px" alt="Foto mahasiswa">@endif
@endsection
