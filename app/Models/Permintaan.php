<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    protected $table = 'permintaan';
    
    protected $primaryKey = 'kode_permintaan';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'kode_permintaan', // Ini akan diisi manual
        'id_pegawai',
        'tanggal',
        'total_barang',
        'status',
        'keterangan'
    ];
    
    protected $casts = [
        'tanggal' => 'date',
    ];
    
    // Relasi ke pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }
    
    // Relasi ke detail permintaan
    public function detail()
    {
        return $this->hasMany(DetailPermintaan::class, 'kode_permintaan', 'kode_permintaan');
    }
    
    // Untuk kompatibilitas dengan kode lama
    public function detail_permintaan_user()
    {
        return $this->hasMany(DetailPermintaan::class, 'kode_permintaan');
    }

    public function riwayat()
    {
        return $this->hasOne(
            RiwayatPermintaan::class,
            'kode_permintaan',
            'kode_permintaan'
        );
    }
}