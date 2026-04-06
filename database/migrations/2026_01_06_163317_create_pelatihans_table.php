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
        Schema::create('pelatihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->string('nama_kegiatan');
            $table->enum('jenis_kegiatan', ['pelatihan', 'seminar', 'workshop', 'webinar']);
            $table->string('penyelenggara');
            $table->date('tanggal_kegiatan');
            $table->integer('durasi_jam')->nullable();
            $table->string('file_sertifikat');
            $table->enum('status_verifikasi', ['pending', 'approve', 'rejected'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelatihans');
    }
};
