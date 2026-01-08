<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        // Kita gunakan DB::table agar lebih aman dari error model
        DB::table('jurusans')->insert([
            ['nama_jurusan' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL', 'kuota' => 72],
            ['nama_jurusan' => 'Teknik Instalasi Tenaga Listrik', 'singkatan' => 'TITL', 'kuota' => 36],
            ['nama_jurusan' => 'Teknik Pemesinan', 'singkatan' => 'TPM', 'kuota' => 108],
            ['nama_jurusan' => 'Teknik Kendaraan Ringan', 'singkatan' => 'TKR', 'kuota' => 108],
            ['nama_jurusan' => 'Teknik Elektronika Industri', 'singkatan' => 'TEI', 'kuota' => 36],
        ]);
    }
}