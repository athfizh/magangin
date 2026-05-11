<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE logbooks MODIFY COLUMN status ENUM('draft', 'submitted', 'revised', 'approved_by_dosen', 'rejected') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE logbooks MODIFY COLUMN status ENUM('draft', 'submitted', 'approved_by_dosen', 'rejected') DEFAULT 'draft'");
    }
};
