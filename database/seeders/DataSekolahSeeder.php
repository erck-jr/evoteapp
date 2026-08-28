<?php

namespace Database\Seeders;

use App\Models\DataSekolah;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DataSekolahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DataSekolah::create([
            'npsn' => '12345678',
            'nama_sekolah' => 'SMA Negeri 1 Contoh',
            'alamat' => 'Jl. Pendidikan No.1, Kota Contoh',
            'nama_kepsek' => 'Drs. Ahmad Zain',
            'nip_kepsek' => '19651231 199001 1 001',
            'logo_sekolah' => 'logo.jpg',
            'kota' => 'Cimahi'
        ]);
    }
}
