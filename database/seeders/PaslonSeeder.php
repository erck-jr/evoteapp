<?php

namespace Database\Seeders;

use App\Models\Paslon;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PaslonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paslon::create([
            'no_urut' => 1,
            'id_siswa_ketua' => 1, // Budi Santoso
            'id_siswa_wakil' => 2, // Siti Aminah
            'gambar_paslon' => 'paslon1.jpg',
            'visi_misi' => 'Mewujudkan OSIS yang aktif, kreatif, dan berprestasi.',
            'periode_paslon' => 1,
        ]);

        Paslon::create([
            'no_urut' => 2,
            'id_siswa_ketua' => 3, // Andi Wijaya
            'id_siswa_wakil' => 4, // Dewi Lestari
            'gambar_paslon' => 'paslon2.jpg',
            'visi_misi' => 'Meningkatkan solidaritas siswa dan semangat belajar.',
            'periode_paslon' => 1,
        ]);
    }
}
