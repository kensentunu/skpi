<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\Relation;

class Organisasi extends Model
{
 use HasFactory, SoftDeletes;
 
    protected $table = 'organisasi';

    protected $fillable = [
        'mahasiswa_id',
        'nama_organisasi',
        'jabatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_organisasi',
        'deskripsi_kegiatan',
        'file_surat_keterangan',
    ];
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date', 
        'verified_at' => 'datetime',
        'validasi_periode' => 'bolean',
        'validasi_jabatan' => 'bolean',
    ];

    protected $appends = [
        'durasi_bulan',
        'is_verified',
        'status_badge_class',
    ];

    //relasi

    public function mahasiswa()
        { 
            return $this->belongsTo(Mahasiswa::class);
        }

    public function verifiedBy()
        {
            return $this->belongsTo(User::class, 'verified_by');
        }

    //scopes

    public function scopeVerified($query)
        {
            return $query->where('status_verifikasi', 'approved');
        }

    public function scopePending($query)
        {
            return $query->where('status_verifikasi', 'pending');
        }    

    public function scopeRejected($query)
        {
            return $query->where('status_verifikasi', 'rejected');
        }


      

    
}; 