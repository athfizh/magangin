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
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('internship_applications')->cascadeOnDelete();

            $table->date('start_date');
            $table->date('end_date');
            $table->string('supervisor_name'); // removed

            $table->enum('status', ['draft', 'submitted', 'approved_by_dosen', 'rejected'])->default('draft');

            $table->timestamp('student_submitted_at')->nullable();
            $table->timestamp('dosen_approved_at')->nullable();
            $table->text('rejection_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};
