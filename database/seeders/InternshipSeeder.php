<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Dosen;
use App\Models\Vacancy;
use Illuminate\Support\Facades\Hash;


class InternshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {



        // Vacancy::create([
        //     'coordinator_id' => $koor->id,
        //     'company_name' => 'PT. Teknologi Maju Jaya',
        //     'position' => ['Fullstack Developer Intern',],
        //     'description' => 'Membantu pengembangan fitur dashboard menggunakan Laravel dan Vue.js. Dicari mahasiswa yang komunikatif.',
        //     'quota' => 3,
        //     'is_active' => true,
        //     'end_date' => now()->addMonths(1),
        // ]);

        // Vacancy::create([
        //     'coordinator_id' => $koor->id,
        //     'company_name' => 'Bank Digital Indonesia',
        //     'position' => ['UI/UX Designer'],
        //     'description' => 'Terlibat dalam proses prototyping aplikasi mobile perbankan terbaru. Mahir Figma diutamakan.',
        //     'quota' => 2,
        //     'is_active' => true,
        //     'end_date' => now()->addWeeks(2),
        // ]);

        // Vacancy::create([
        //     'coordinator_id' => $koor->id,
        //     'company_name' => 'Cyber Security Solution',
        //     'position' => ['Security Analyst'],
        //     'description' => 'Mempelajari cara mitigasi serangan siber dan audit keamanan jaringan lokal.',
        //     'quota' => 1,
        //     'is_active' => false,
        //     'end_date' => now()->subDays(5),
        // ]);
    }
}
