@extends('layouts.app')
@section('title','Dashboard - SIAKAD Mini')
@section('content')
<style>
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:22px}.stat{padding:20px;display:flex;align-items:center;gap:15px}.stat-icon{width:46px;height:46px;border-radius:12px;background:#edf2ff;color:#315efb;display:grid;place-items:center;font-size:22px}.stat strong{display:block;font-size:25px}.stat span{color:var(--muted);font-size:13px}.section-title{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}.section-title h2{font-size:18px;margin:0}.api-status{color:var(--muted);font-size:13px}.loading-row{text-align:center;color:var(--muted);padding:24px!important}@media(max-width:850px){.stats{grid-template-columns:1fr}}
</style>
<div class="page-heading">
    <div><h1>Dashboard</h1><p>Selamat datang, {{ auth()->user()->name }}.</p></div>
</div>
<section class="stats">
    <div class="card stat"><div class="stat-icon">♙</div><div><strong>{{ $jumlahMahasiswa }}</strong><span>Total Mahasiswa</span></div></div>
    <div class="card stat"><div class="stat-icon">▤</div><div><strong>{{ $jumlahMatkul }}</strong><span>Total Mata Kuliah</span></div></div>
    <div class="card stat"><div class="stat-icon">◉</div><div><strong>{{ ucfirst(auth()->user()->role) }}</strong><span>Peran Aktif</span></div></div>
</section>
<section class="card">
    <div class="card-pad">
        <div class="section-title"><h2>Mata Kuliah Terbaru</h2><span class="api-status" id="api-status">Memuat data API…</span></div>
        <div id="api-error"></div>
        <div class="table-wrap">
            <table id="api-table"><thead><tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th></tr></thead><tbody><tr><td class="loading-row" colspan="3">Memuat data...</td></tr></tbody></table>
        </div>
    </div>
</section>
<script>
fetch('/api/v1/mata-kuliah',{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}})
.then(async r=>{if(!r.ok) throw new Error('HTTP '+r.status); return r.json();})
.then(j=>{const items=j.data.data||[];const tbody=document.querySelector('#api-table tbody');tbody.textContent='';
document.getElementById('api-status').textContent=items.length+' mata kuliah';
if(!items.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=3;td.className='loading-row';td.textContent='Belum ada mata kuliah';tr.appendChild(td);tbody.appendChild(tr);return;}
items.forEach(x=>{const tr=document.createElement('tr');['kode','nama','sks'].forEach(key=>{const td=document.createElement('td');td.textContent=x[key]??'';tr.appendChild(td);});tbody.appendChild(tr);});})
.catch(e=>{document.getElementById('api-status').textContent='Gagal memuat';document.querySelector('#api-error').className='errors';document.querySelector('#api-error').textContent='Gagal memuat API: '+e.message;document.querySelector('#api-table tbody').innerHTML='<tr><td class="loading-row" colspan="3">Data tidak tersedia</td></tr>';});
</script>
@endsection
