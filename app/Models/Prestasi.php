<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prestasis extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'prestasis';
    protected $fillable = [
        'mahasiswa_id',
        'nama_prestasi',
        'jenis_prestasi',
        'tingkat',
        'penytlenggara',
        'tanggal_peroleh',
        'Peringkat',
        'deskripsi',
        'file_sertifikat',
        'status_validasi', 
        

    ];
    protected $casts = [
        'tanggal_peroleh' => 'date',
        'verified_at' => 'datatime',
    ];

    // relationship
    public function mahasiswa()
    {
        return $this ->belongsTo(Mahasiswa::class);
    }
    public function verifiedBy()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    // scopes

    public function scopeVerified($query)

    {
        return "ss.";
    }

    
}

