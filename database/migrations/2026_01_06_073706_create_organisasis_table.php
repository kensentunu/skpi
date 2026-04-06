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
        Schema::create('organisasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->nullable()->constrained('mahasiswa')->onDelete('cascade');
            $table->string('nama_organisasi');
            $table->enum('jenis_organisasi', ['kampus', 'eksternal', 'komunitas']);
            $table->string(('jabatan'));
            $table->date('tamgga_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->enum('status_organisasi', ['aktif', 'selesai']);
            $table->text('deskrisi_kegiatan');
            $table->string('file_surat_keterangan')->nullable();
            $table->enum('status_verifikasi', ['pending', 'approved', 'rejected', 'need_evidence'])->default('pending');
            $table->boolean('validasi_periode')->default(false);
            $table->boolean('validasi_jabatan')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organisasis');
    }
};
