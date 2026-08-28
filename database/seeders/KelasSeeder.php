<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelas = [
            ['nama' => 'X IPA 1', 'tingkat' => 'X'],
            ['nama' => 'XI IPA 1', 'tingkat' => 'XI'],
            ['nama' => 'XII IPA 1', 'tingkat' => 'XII'],
        ];

        foreach ($kelas as $k) {
            Kelas::create($k);
        }
    }
}
