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
        Schema::table('placement_drives', function (Blueprint $table) {
            // Add position_title column if it doesn't exist
            if (!Schema::hasColumn('placement_drives', 'position_title')) {
                $table->string('position_title')->nullable()->after('position');
            }

            // Add eligible_branches as JSON if it doesn't exist
            if (!Schema::hasColumn('placement_drives', 'eligible_branches')) {
                $table->json('eligible_branches')->nullable()->after('branch');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('placement_drives', function (Blueprint $table) {
            $table->dropColumn(['position_title', 'eligible_branches']);
        });
    }
};
