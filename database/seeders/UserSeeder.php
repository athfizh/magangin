<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Dosen;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed users untuk semua role beserta data dosen pembimbing.
     */
    public function run(): void
    {
        // Student
        User::create([
            'username' => 'student',
            'password' => Hash::make('std123'),
            'role' => 'student',
        ]);

        // Coordinator 1
        User::create([
            'username' => 'koor',
            'password' => Hash::make('pw'),
            'role' => 'intern_coordinator',
        ]);

        // Coordinator 2
        $userCoordinator2 = User::create([
            'username' => 'koor2',
            'password' => Hash::make('pw'),
            'role' => 'intern_coordinator',
        ]);

        // Admin
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Dosen 1
        $userDosen1 = User::create([
            'username' => 'dosen1',
            'password' => Hash::make('password'),
            'role' => 'supervisor',
        ]);

        //  Dosen 2 
        $userDosen2 = User::create([
            'username' => 'dosen2',
            'password' => Hash::make('password'),
            'role' => 'supervisor',
        ]);

        Dosen::create([
            'user_id' => $userCoordinator2->id,
            'nip' => '199001012015011001',
            'full_name' => 'Dr. Budi Santoso, M.T.',
            'program_studi' => 'Teknik Informatika',
            'skills' => ['Artificial Intelligence', 'Data Science', 'Python'],
            'phone' => '081234567890',
            'quota' => 5,
        ]);

        Dosen::create([
            'user_id' => $userDosen1->id,
            'nip' => '198801012015011001',
            'full_name' => 'Dr. Aris Santoso, M.T.',
            'program_studi' => 'Teknik Informatika',
            'skills' => ['Artificial Intelligence', 'Data Science', 'Python'],
            'phone' => '081234567890',
            'quota' => 5,
        ]);

        Dosen::create([
            'user_id' => $userDosen2->id,
            'nip' => '199005122018022002',
            'full_name' => 'Siti Aminah, M.Kom.',
            'program_studi' => 'Sistem Informasi',
            'skills' => ['Web Development', 'UI/UX Design', 'Laravel'],
            'phone' => '089876543210',
            'quota' => 3,
        ]);

    }
}
