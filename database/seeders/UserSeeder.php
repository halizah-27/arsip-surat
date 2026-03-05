<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'sdmpangandaran50@gmail.com'],
            [
                'name' => 'admin sdm',
                'password' => Hash::make('Pangandaran65'),
                'role' => 'admin',
            ]
        );

        // User SDM
        User::updateOrCreate(
            ['email' => 'petugassdm@gmail.com'],
            [
                'name' => 'petugas',
                'password' => Hash::make('Pangandaran12'),
                'role' => 'sdm',
            ]
        );

        // User SDM 2
        User::updateOrCreate(
            ['email' => 'sdm2@polres.com'],
            [
                'name' => 'Petugas SDM 2',
                'password' => Hash::make('password123'),
                'role' => 'sdm',
            ]
        );
    }
}
