<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        // 4 data contoh sesuai modul + 20 data acak dari factory
        Mahasiswa::create([
            'jurusan_id' => 1,
            'nim' => '23001',
            'nama' => 'Andi Saputra',
            'angkatan' => 2023,
            'semester' => 6,
            'alamat' => 'Jl. Merdeka No. 1',
        ]);

        Mahasiswa::factory(20)->create();
    }
}