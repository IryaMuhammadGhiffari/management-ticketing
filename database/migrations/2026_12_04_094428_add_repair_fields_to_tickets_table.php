<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('pic_perbaikan')->nullable()->after('catatan');
            $table->longText('foto_bukti_perbaikan')->nullable()->after('pic_perbaikan');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['pic_perbaikan', 'foto_bukti_perbaikan']);
        });
    }
};
