<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;
    
    protected $table = 'kendaraan';
    protected $primaryKey = 'id_kendaraan';
    
    // PENTING: Nonaktifkan timestamps jika tabel tidak punya created_at & updated_at
    public $timestamps = false;
    
    protected $fillable = [
        'nama_kendaraan',
        'plat_nomor',
        'status',
        'id_jenis'
    ];
    
    /**
     * Relasi ke JenisKendaraan
     */
    public function jenis()
    {
        return $this->belongsTo(JenisKendaraan::class, 'id_jenis', 'id_jenis');
    }
    
    /**
     * Relasi ke PeminjamanDetail
     */
    public function peminjamanDetail()
    {
        return $this->hasMany(PeminjamanDetail::class, 'id_kendaraan', 'id_kendaraan');
    }
    
    /**
     * Relasi many-to-many ke Peminjaman
     */
    public function peminjaman()
    {
        return $this->belongsToMany(
            Peminjaman::class,
            'peminjaman_detail',
            'id_kendaraan',
            'id_peminjaman'
        );
    }
}