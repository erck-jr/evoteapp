<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            KelasSeeder::class,
            SiswaSeeder::class,
            PeriodSeeder::class,
            PaslonSeeder::class,
            DataSekolahSeeder::class,
            VoteSeeder::class,
            BASeeder::class,
        ]);
    }
}
