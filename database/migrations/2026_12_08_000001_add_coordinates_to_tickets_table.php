<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table): void {
            $table->decimal('lat', 10, 7)->nullable()->after('foto_bukti_perbaikan');
            $table->decimal('lng', 10, 7)->nullable()->after('lat');
            $table->decimal('akurasi_m', 8, 2)->nullable()->after('lng');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table): void {
            $table->dropColumn(['lat', 'lng', 'akurasi_m']);
        });
    }
};
