<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create(['name'=>'Administrator','email'=>'admin@siakad.test','password'=>Hash::make('password'),'role'=>'admin']);
        $dosenUser = User::create(['name'=>'Dosen Demo','email'=>'dosen@siakad.test','password'=>Hash::make('password'),'role'=>'dosen']);
        $mhsUser = User::create(['name'=>'Mahasiswa Demo','email'=>'mahasiswa@siakad.test','password'=>Hash::make('password'),'role'=>'mahasiswa']);

        $dosen = Dosen::create(['user_id'=>$dosenUser->id,'nidn'=>'0011223344','nama'=>'Dosen Demo','bidang_keahlian'=>'Sistem Informasi']);
        Mahasiswa::create(['user_id'=>$mhsUser->id,'nim'=>'20260001','nama'=>'Mahasiswa Demo','program_studi'=>'Sistem Informasi','angkatan'=>'2026']);
        $mk = MataKuliah::create(['kode'=>'SI101','nama'=>'Pemrograman Web','sks'=>3,'semester'=>'3','deskripsi'=>'Dasar pengembangan aplikasi web']);
        MataKuliah::create(['kode'=>'SI102','nama'=>'Basis Data','sks'=>3,'semester'=>'3','deskripsi'=>'Perancangan dan implementasi basis data']);
        Kelas::create(['mata_kuliah_id'=>$mk->id,'dosen_id'=>$dosen->id,'kode'=>'SI101-A','tahun_ajaran'=>'2026/2027','kapasitas'=>40,'ruangan'=>'LAB 1']);
    }
}
