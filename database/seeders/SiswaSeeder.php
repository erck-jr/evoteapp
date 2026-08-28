<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswa = [
            ['nisn' => '10001', 'nama' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'id_kelas' => 1],
            ['nisn' => '10002', 'nama' => 'Siti Aminah', 'jenis_kelamin' => 'P', 'id_kelas' => 1],
            ['nisn' => '10003', 'nama' => 'Andi Wijaya', 'jenis_kelamin' => 'L', 'id_kelas' => 2],
            ['nisn' => '10004', 'nama' => 'Dewi Lestari', 'jenis_kelamin' => 'P', 'id_kelas' => 2],
        ];

        foreach ($siswa as $s) {
            Siswa::create($s);
        }
    }
}
