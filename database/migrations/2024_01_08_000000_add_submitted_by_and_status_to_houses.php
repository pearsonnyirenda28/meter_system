<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('houses', function (Blueprint $table) {
            // who submitted the house (nullable – admin creations might not have a specific submitter)
            $table->foreignId('submitted_by')->nullable()->after('ward_id')->constrained('users')->nullOnDelete();
        });

        // Add 'pending' to the status enum
        DB::statement("ALTER TABLE houses MODIFY COLUMN status ENUM('active','inactive','suspended','pending') DEFAULT 'active'");
    }

    public function down(): void
    {
        // Revert the status column back to original
        DB::statement("ALTER TABLE houses MODIFY COLUMN status ENUM('active','inactive','suspended') DEFAULT 'active'");

        Schema::table('houses', function (Blueprint $table) {
            $table->dropForeign(['submitted_by']);
            $table->dropColumn('submitted_by');
        });
    }
};