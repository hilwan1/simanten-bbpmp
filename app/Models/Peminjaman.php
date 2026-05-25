<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;
    
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    public $incrementing = false; // Karena primary key bukan auto increment
    protected $keyType = 'string';
    
    // PENTING: Nonaktifkan timestamps jika tabel tidak punya created_at & updated_at
    public $timestamps = false;
    
    protected $fillable = [
        'id_peminjaman',
        'start_date',
        'end_date',
        'status',
        'keperluan',
        'id_pegawai'
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];
    
    /**
     * Relasi ke Pegawai
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }
    
    /**
     * Relasi ke detail peminjaman
     */
    public function detail()
    {
        return $this->hasMany(PeminjamanDetail::class, 'id_peminjaman', 'id_peminjaman');
    }
    
    /**
     * Shortcut ambil kendaraan (melalui detail)
     */
    public function kendaraan()
    {
        return $this->belongsToMany(
            Kendaraan::class,
            'peminjaman_detail',
            'id_peminjaman',
            'id_kendaraan'
        )->withPivot('id_supir');
    }
}