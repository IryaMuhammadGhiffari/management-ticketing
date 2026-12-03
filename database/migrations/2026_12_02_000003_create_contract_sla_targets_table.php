<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_sla_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->string('priority', 2);
            $table->decimal('response_work_hours', 5, 2);
            $table->decimal('internal_resolution_work_hours', 6, 2)->nullable();
            $table->timestamps();

            $table->unique(['contract_id', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_sla_targets');
    }
};
