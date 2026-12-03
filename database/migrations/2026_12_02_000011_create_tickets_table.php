<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket')->unique();
            $table->foreignId('unit_id')->constrained()->restrictOnDelete();
            $table->foreignId('parent_ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->text('deskripsi');
            $table->timestamp('waktu_laporan');
            $table->timestamp('waktu_input');
            $table->string('pelapor_nama');
            $table->string('pelapor_kontak')->nullable();
            $table->string('jalur', 10)->default('lengkap');
            $table->foreignId('kategori_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('penyebab')->nullable();
            $table->string('pihak_penyebab', 20)->nullable();
            $table->string('prioritas', 2)->nullable();
            $table->string('status', 32)->default('baru');
            $table->string('status_penanganan', 20)->nullable();
            $table->foreignId('penanggung_jawab_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sumber', 20)->default('whatsapp_manual');
            $table->boolean('dalam_masa_layanan')->default(true);
            $table->boolean('dihitung_sla')->default(true);
            $table->timestamp('waktu_pesan_status_terkirim')->nullable();
            $table->timestamp('waktu_respons_awal')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamp('waktu_ditutup')->nullable();
            $table->unsignedInteger('jumlah_reopen')->default(0);
            $table->string('alasan_pembatalan')->nullable();
            $table->timestamps();

            $table->index(['unit_id', 'status']);
            $table->index(['status', 'waktu_laporan']);
            $table->index('waktu_laporan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
