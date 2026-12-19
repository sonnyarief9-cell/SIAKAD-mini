@extends('layouts.app')
@section('title','Login - SIAKAD Mini')
@section('content')
<div class="card card-pad">
<h1>Masuk ke Akun</h1>
<p>Gunakan email dan kata sandi untuk melanjutkan.</p>
<form method="POST" action="{{ route('login') }}">@csrf
<label class="field">Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required></label>
<label class="field">Kata Sandi<input type="password" name="password" placeholder="Masukkan kata sandi" required></label>
<label style="display:flex;align-items:center;gap:8px;font-weight:400;margin:18px 0"><input type="checkbox" name="remember" style="width:auto"> Ingat saya</label>
<button class="btn" type="submit">Masuk</button>
</form><p><a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
