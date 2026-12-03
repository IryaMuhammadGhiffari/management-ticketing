<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_work_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1 = Senin ... 7 = Minggu (ISO-8601)
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();

            $table->unique(['contract_id', 'day_of_week', 'start_time'], 'contract_work_hours_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_work_hours');
    }
};
