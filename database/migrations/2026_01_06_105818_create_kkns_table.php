<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kkns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->string('lokasi_kkn');
            $table->string('desa');
            $table->string('periode');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('tema_kkn');
            $table->text('deskripsi_kegiatan');
            $table->string('file_laporan');
            $table->enum('status_verifikasi', ['pending', 'approve', 'rejected',])->default('pending');
            $table->boolean('validasi_laporan')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kkns');
    }
};
