<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subcategory')->nullable();
            $table->string('responsible_party', 20)->default('egzy');
            $table->string('sla_treatment', 30)->default('running');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['name', 'subcategory']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
