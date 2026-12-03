<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->string('pks_number');
            $table->date('starts_at');
            $table->date('ends_at');
            $table->string('status', 20)->default('include');
            $table->string('calculation_basis', 20)->default('work_hours');
            $table->unsignedSmallInteger('service_months')->default(12);
            $table->string('media_communication')->nullable();
            $table->timestamps();

            $table->unique(['client_id', 'pks_number']);
            $table->index(['client_id', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
