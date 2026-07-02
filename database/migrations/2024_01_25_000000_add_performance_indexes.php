<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Meter readings indexes (add only if not already present)
        $this->addIndexIfNotExists('meter_readings', 'meter_readings_house_date_index', ['house_id', 'reading_date']);
        $this->addIndexIfNotExists('meter_readings', 'meter_readings_reading_date_index', ['reading_date']);
        $this->addIndexIfNotExists('meter_readings', 'meter_readings_period_index', ['billing_year', 'billing_period']);
        $this->addIndexIfNotExists('meter_readings', 'meter_readings_user_id_index', ['user_id']);

        // Houses indexes
        $this->addIndexIfNotExists('houses', 'houses_ward_id_index', ['ward_id']);
        $this->addIndexIfNotExists('houses', 'houses_status_index', ['status']);
        $this->addIndexIfNotExists('houses', 'houses_deleted_at_index', ['deleted_at']);

        // Damaged meters indexes
        $this->addIndexIfNotExists('damaged_meters', 'damaged_meters_status_index', ['status']);
        $this->addIndexIfNotExists('damaged_meters', 'damaged_meters_reported_at_index', ['reported_at']);

        // Users indexes
        $this->addIndexIfNotExists('users', 'users_role_index', ['role']);
    }

    public function down(): void
    {
        // No need to drop indexes in rollback
    }

    private function addIndexIfNotExists(string $table, string $indexName, array $columns): void
    {
        $columnsStr = implode(', ', $columns);

        // Check if index already exists
        $indexExists = DB::selectOne(
            "SELECT COUNT(*) as count FROM INFORMATION_SCHEMA.STATISTICS
             WHERE table_schema = DATABASE()
               AND table_name = ?
               AND index_name = ?",
            [$table, $indexName]
        );

        if ($indexExists && $indexExists->count == 0) {
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$columnsStr})");
        }
    }
};