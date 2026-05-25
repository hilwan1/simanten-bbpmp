<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPermintaan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_permintaan';
    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'kode_permintaan',
        'id_pegawai',
        'nomor_dokumen',
        'status',
    ];

    // Relasi ke Permintaan
    public function permintaan()
    {
        return $this->belongsTo(Permintaan::class, 'kode_permintaan', 'kode_permintaan');
    }

    // Relasi ke Pegawai (BUKAN users)
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }
}