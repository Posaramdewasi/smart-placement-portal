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
        Schema::create('placement_drives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('position');
            $table->decimal('package', 10, 2);
            $table->decimal('base_salary', 10, 2)->nullable();
            $table->decimal('variable_pay', 10, 2)->nullable();
            $table->decimal('bonus', 10, 2)->nullable();
            $table->integer('no_of_positions');
            $table->string('branch')->nullable(); // comma-separated or JSON
            $table->decimal('min_cgpa', 3, 2)->default(0);
            $table->integer('max_backlog')->default(0);
            $table->dateTime('registration_deadline');
            $table->dateTime('interview_date');
            $table->string('interview_location')->nullable();
            $table->enum('status', ['draft', 'published', 'active', 'completed', 'cancelled'])->default('draft');
            $table->text('eligibility_criteria')->nullable();
            $table->string('job_type')->nullable(); // Full-time, Internship, etc.
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placement_drives');
    }
};
