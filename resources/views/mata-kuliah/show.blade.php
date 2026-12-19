@extends('layouts.app')
@section('content')<h1>{{ $mataKuliah->nama }}</h1><p>Kode: {{ $mataKuliah->kode }}</p><p>SKS: {{ $mataKuliah->sks }}</p><p>Semester: {{ $mataKuliah->semester }}</p><p>{{ $mataKuliah->deskripsi }}</p>@endsection
