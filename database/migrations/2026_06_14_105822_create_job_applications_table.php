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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('placement_drive_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['applied', 'eligible', 'interview_scheduled', 'rejected', 'offered', 'accepted', 'withdrawn'])->default('applied');
            $table->text('rejection_reason')->nullable();
            $table->dateTime('applied_at');
            $table->dateTime('interview_at')->nullable();
            $table->string('interview_round')->nullable(); // Technical, HR, etc.
            $table->text('interview_feedback')->nullable();
            $table->enum('interview_result', ['pass', 'fail', 'pending', 'pending_result'])->nullable();
            $table->decimal('offered_salary', 10, 2)->nullable();
            $table->dateTime('offer_acceptance_deadline')->nullable();
            $table->enum('offer_status', ['pending', 'accepted', 'rejected', 'withdrawn'])->nullable();
            $table->dateTime('offer_accepted_at')->nullable();
            $table->boolean('is_eligible')->default(true);
            $table->text('eligibility_check_details')->nullable(); // JSON or text with reasons
            $table->integer('interview_order')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['student_id', 'placement_drive_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
