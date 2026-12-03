<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number')->unique();
            $table->string('type');
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->date('bast_date');
            $table->date('service_end_date');
            $table->string('service_status', 20)->default('include');
            $table->string('service_status_override', 20)->nullable();
            $table->string('service_status_override_reason')->nullable();
            $table->string('app_version')->nullable();
            $table->string('mdm_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['location_id', 'service_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
