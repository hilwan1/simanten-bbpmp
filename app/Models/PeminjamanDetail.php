<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanDetail extends Model
{
    protected $table = 'peminjaman_detail';
    protected $primaryKey = null; // Tidak ada primary key (composite key)
    public $incrementing = false;
    
    // PENTING: Nonaktifkan timestamps
    public $timestamps = false;
    
    protected $fillable = [
        'id_peminjaman',
        'id_kendaraan',
        'id_supir'
    ];
    
    /**
     * Relasi ke Peminjaman
     */
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
    
    /**
     * Relasi ke Kendaraan
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }
    
    /**
     * Relasi ke Supir
     */
    public function supir()
    {
        return $this->belongsTo(Supir::class, 'id_supir', 'id_supir');
    }
}