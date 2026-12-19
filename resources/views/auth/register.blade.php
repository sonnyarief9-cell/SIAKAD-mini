@extends('layouts.app')
@section('title','Registrasi - SIAKAD Mini')
@section('content')
<div class="card card-pad">
<h1>Buat Akun Baru</h1>
<p>Daftarkan akun untuk mengakses SIAKAD Mini.</p>
<form method="POST" action="{{ route('register') }}">@csrf
<label class="field">Nama<input name="name" value="{{ old('name') }}" required></label>
<label class="field">Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label class="field">Role<select name="role"><option value="mahasiswa">Mahasiswa</option><option value="dosen">Dosen</option><option value="admin">Admin</option></select></label>
<label class="field">Password<input type="password" name="password" required></label>
<label class="field">Konfirmasi Password<input type="password" name="password_confirmation" required></label>
<button class="btn">Daftar</button>
</form>
<p class="auth-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
