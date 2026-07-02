<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meter_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // who recorded it
            $table->decimal('reading_value', 12, 2);
            $table->decimal('previous_reading', 12, 2)->nullable();
            $table->decimal('units_consumed', 12, 2)->storedAs('reading_value - IFNULL(previous_reading, reading_value)');
            $table->decimal('amount_due', 10, 2)->nullable(); // calculated on save
            $table->date('reading_date');
            $table->enum('billing_period', ['january','february','march','april','may','june',
                                            'july','august','september','october','november','december']);
            $table->year('billing_year');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('unique_hash')->unique()->nullable();
            $table->enum('status', ['pending', 'billed', 'paid'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['house_id', 'billing_year', 'billing_period']);
            $table->index('reading_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meter_readings');
    }
};
