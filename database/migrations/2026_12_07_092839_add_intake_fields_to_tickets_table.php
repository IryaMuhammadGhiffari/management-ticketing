<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('pelapor_email')->nullable()->after('pelapor_kontak');
            $table->string('external_id')->nullable()->after('nomor_tiket');
            $table->index('external_id');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex(['external_id']);
            $table->dropColumn(['pelapor_email', 'external_id']);
        });
    }
};
