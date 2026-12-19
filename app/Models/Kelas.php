<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;
    protected $table = 'kelas';
    protected $fillable = ['mata_kuliah_id', 'dosen_id', 'kode', 'tahun_ajaran', 'kapasitas', 'ruangan'];
    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function dosen() { return $this->belongsTo(Dosen::class); }
    public function krs() { return $this->hasMany(Krs::class); }
}
