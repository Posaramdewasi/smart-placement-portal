<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo_path')->nullable();
            $table->string('industry')->nullable();
            $table->string('website')->nullable();
            $table->text('description')->nullable();
            $table->text('eligibility_criteria')->nullable();
            $table->decimal('min_cgpa', 4, 2)->nullable();
            $table->text('allowed_branches')->nullable();
            $table->decimal('package_min', 12, 2)->nullable();
            $table->decimal('package_max', 12, 2)->nullable();
            $table->string('package_currency', 10)->default('INR');
            $table->string('location_city')->nullable();
            $table->string('location_state')->nullable();
            $table->string('location_country')->default('India');
            $table->text('location_address')->nullable();
            $table->string('hr_name');
            $table->string('hr_email');
            $table->string('hr_phone', 20);
            $table->string('hr_designation')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
