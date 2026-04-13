<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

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
