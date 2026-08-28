<?php

namespace Database\Seeders;

use App\Models\BeritaAcara;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BASeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BeritaAcara::create([
            'nomor' => '002',
            'tanggal' => Carbon::now(),
            'nama_ttd' => 'Hendro Kartiko',
            'jabatan_ttd' => 'Pembina OSIS',
            'nip_ttd' => '19650929 198903 1 001',
            'tempat_pemilihan' => 'Aula Sekolah',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '16:00',
        ]);
    }
}
