<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique(); // Nomor surat/permintaan
            $table->foreignId('bidang_asal_id')->constrained('bidangs')->cascadeOnDelete(); // Bidang 1, 2, 3
            $table->foreignId('bidang_tujuan_id')->constrained('bidangs')->cascadeOnDelete(); // Bidang Utama
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('uraian');
            $table->integer('jumlah');
            $table->string('satuan');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaans');
    }
};
