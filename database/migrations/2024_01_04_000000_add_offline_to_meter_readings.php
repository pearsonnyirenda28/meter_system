<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meter_readings', function (Blueprint $table) {
            $table->boolean('is_synced_from_offline')->default(false)->after('status');
            $table->string('sync_batch_id')->nullable()->after('is_synced_from_offline');
        });
    }

    public function down(): void
    {
        Schema::table('meter_readings', function (Blueprint $table) {
            $table->dropColumn(['is_synced_from_offline', 'sync_batch_id']);
        });
    }
};