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
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->nullable()->constrained('mahasiswa')->onDelete('set null');
            $table->string('nama_prestasi');
            $table->enum('nama_prestasi',['Akademik', 'Non_Akademik', 'Kompetisi', 'Lomba']);
            $table->enum('tingkat', ['lokal', 'regional', 'nasional', 'internasional']);
            $table->string('penyelenggara');
            $table->date('tanggal_peroleh');
            $table->string('peringkat')->nullable();
            $table->text('deskripsi');
            $table->string('file_sertifikat');
            $table->enum('status_verifikasi', ['pending', 'approved', 'rejected', 'need_clarification'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
