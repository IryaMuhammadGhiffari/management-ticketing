<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('regency');
            $table->string('pic_name');
            $table->string('pic_phone');
            $table->boolean('has_written_permission')->default(false); // PKS Pasal 4 ayat 2 huruf h
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['regency', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
