@extends('layouts.app')
@section('content')
<div class="page-heading"><div><h1>Data Mata Kuliah</h1><p>Kelola katalog mata kuliah.</p></div></div>
<div class="toolbar"><form><input name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama"><button class="btn">Cari</button></form><a class="btn" href="{{ route('mata-kuliah.create') }}">+ Tambah Mata Kuliah</a></div>
<div class="card table-wrap"><table><thead><tr><th>Kode</th><th>Nama</th><th>SKS</th><th>Aksi</th></tr></thead><tbody>
@foreach($mataKuliahs as $m)<tr><td>{{ $m->kode }}</td><td>{{ $m->nama }}</td><td>{{ $m->sks }}</td><td>
<div class="actions"><a class="btn btn-secondary btn-sm" href="{{ route('mata-kuliah.show',$m) }}">Lihat</a><a class="btn btn-secondary btn-sm" href="{{ route('mata-kuliah.edit',$m) }}">Edit</a>
<form method="POST" action="{{ route('mata-kuliah.destroy',$m) }}" onsubmit="return confirm('Hapus mata kuliah?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></div>
</td></tr>@endforeach</tbody></table></div><div class="pagination">{{ $mataKuliahs->links() }}</div>
@endsection
