<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->string('account_number')->unique();
            $table->string('customer_name');
            $table->string('address');
            $table->string('suburb')->nullable();
            $table->string('city')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('meter_serial')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->decimal('rate_per_unit', 8, 4)->default(0.50); // cost per kWh/unit
            $table->decimal('standing_charge', 8, 2)->default(5.00); // monthly fixed charge
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
