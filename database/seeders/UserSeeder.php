<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'student',
            'password' => Hash::make('std123'),
            'role' => 'student',
        ]);

        User::factory()->create([
            'username' => 'supervisor',
            'password' => Hash::make('spv'),
            'role' => 'supervisor',
        ]);

        User::factory()->create([
            'username' => 'intern_coordinator',
            'password' => Hash::make('ic'),
            'role' => 'intern_coordinator',
        ]);

        User::factory()->create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
    }
}
