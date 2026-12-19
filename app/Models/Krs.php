<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    use HasFactory;
    protected $table = 'krs';
    protected $fillable = ['mahasiswa_id', 'kelas_id', 'nilai', 'status'];
    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function kelas() { return $this->belongsTo(Kelas::class); }
}
