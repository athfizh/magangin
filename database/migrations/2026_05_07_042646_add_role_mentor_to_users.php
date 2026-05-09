<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('student', 'supervisor', 'intern_coordinator', 'admin', 'mentor') DEFAULT 'student'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('student', 'supervisor', 'intern_coordinator', 'admin') DEFAULT 'student'");

        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
