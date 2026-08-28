<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin@smpn9ambon.sch.id',
            'name' => 'admin',
            'role' => 'admin',
            'nisn' => null,
            'password' => Hash::make('password'),
        ]);
        User::create([
            'username' => null,
            'name' => 'Budi',
            'role' => 'siswa',
            'nisn' => '10001',
            'password' => Hash::make('password'),
        ]);
    }
}
