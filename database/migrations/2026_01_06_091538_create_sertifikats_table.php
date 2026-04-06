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
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->foreign('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->string('nama_sertifikat');
            $table->enum('jenis_sertifikat', ['bahasa', 'soft_skill', 'technical', 'lainnya']);
            $table->string('penyelenggara');
            $table->string('nomor_sertifikat')->nullable();
            $table->date('tanggal_terbit');
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->string('skor')->nullable();
            $table->string('file_sertifikat');
            $table->enum('status_verifikasi', ['pending', 'approved', 'rejected', 'need_reupload'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};
