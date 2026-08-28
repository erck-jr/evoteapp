<?php

namespace Database\Seeders;

use App\Models\Vote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vote::create([
            'nisn' => '10001',
            'id_paslon' => 1,
            'id_period' => 1,
        ]);
        Vote::create([
            'nisn' => '10002',
            'id_paslon' => 2,
            'id_period' => 1,
        ]);
        Vote::create([
            'nisn' => '10003',
            'id_paslon' => 1,
            'id_period' => 1,
        ]);
        Vote::create([
            'nisn' => '10004',
            'id_paslon' => 1,
            'id_period' => 1,
        ]);
    }
}
