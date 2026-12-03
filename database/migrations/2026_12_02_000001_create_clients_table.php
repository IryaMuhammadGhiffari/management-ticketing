<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('regency');
            $table->string('province');
            $table->string('pic_name');
            $table->string('pic_phone');
            $table->string('whatsapp_group_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['province', 'regency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
