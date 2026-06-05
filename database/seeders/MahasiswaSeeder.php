<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '202401001',
            'nama' => 'Muhammad Rizky',
            'email' => 'rizky@mhs.id',
            'prodi' => 'Teknologi Rekayasa Perangkat Lunak',
            'angkatan' => '2024'
        ]);

        Mahasiswa::create([
            'nim' => '202401002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@mhs.id',
            'prodi' => 'Teknik Informatika',
            'angkatan' => '2024'
        ]);
    }
}
