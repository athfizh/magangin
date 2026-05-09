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
        Schema::table('logbooks', function (Blueprint $table) {
            $table->dropColumn('supervisor_name');
            $table->timestamp('mentor_approved_at')->nullable();
        });
        DB::statement("ALTER TABLE logbooks MODIFY COLUMN status ENUM('draft', 'submitted', 'approved_by_mentor', 'approved_by_dosen', 'rejected') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('logbooks')
            ->where('status', 'approved_by_mentor')
            ->update([
                'status' => 'submitted'
            ]);

        DB::statement("
            ALTER TABLE logbooks 
            MODIFY COLUMN status 
            ENUM(
                'draft',
                'submitted',
                'approved_by_dosen',
                'rejected'
            ) DEFAULT 'draft'
        ");

        Schema::table('logbooks', function (Blueprint $table) {
            $table->string('supervisor_name');
            $table->dropColumn('mentor_approved_at');
        });
    }
};
