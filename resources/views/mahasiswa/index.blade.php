@extends('layouts.app')
@section('content')
<div class="page-heading"><div><h1>Data Mahasiswa</h1><p>Kelola informasi mahasiswa akademik.</p></div></div>
<div class="toolbar"><form><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIM"><button class="btn">Cari</button></form><a class="btn" href="{{ route('mahasiswa.create') }}">+ Tambah Mahasiswa</a></div>
<div class="card table-wrap"><table><thead><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Aksi</th></tr></thead><tbody>
@foreach($mahasiswas as $m)<tr><td>{{ $m->nim }}</td><td>{{ $m->nama }}</td><td>{{ $m->program_studi }}</td><td class="actions">
<a class="btn btn-secondary btn-sm" href="{{ route('mahasiswa.show',$m) }}">Lihat</a><a class="btn btn-secondary btn-sm" href="{{ route('mahasiswa.edit',$m) }}">Edit</a>
<form method="POST" action="{{ route('mahasiswa.destroy',$m) }}" onsubmit="return confirm('Hapus data mahasiswa?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
</td></tr>@endforeach
</tbody></table></div><div class="pagination">{{ $mahasiswas->links() }}</div>
@endsection
