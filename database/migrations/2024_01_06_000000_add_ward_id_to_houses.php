<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('houses', function (Blueprint $table) {
            $table->foreignId('ward_id')->nullable()->after('meter_serial')->constrained()->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('houses', function (Blueprint $table) {
            $table->dropForeign(['ward_id']);
            $table->dropColumn('ward_id');
        });
    }
};