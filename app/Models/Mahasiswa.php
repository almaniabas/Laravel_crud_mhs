<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Laravel secara default mencari tabel jamak (mahasiswas), kita tegaskan di sini
    protected $table = 'mahasiswas'; 
    
    protected $fillable = ['nim', 'nama', 'email', 'prodi', 'angkatan'];
}
