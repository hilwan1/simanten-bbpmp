<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKendaraan extends Model
{
    use HasFactory;
    
    protected $table = 'jenis_kendaraan';
    protected $primaryKey = 'id_jenis';
    
    // PENTING: Nonaktifkan timestamps jika tabel tidak punya created_at & updated_at
    public $timestamps = false;
    
    protected $fillable = [
        'nama_jenis'
    ];
    
    /**
     * Relasi ke Kendaraan
     */
    public function kendaraan()
    {
        return $this->hasMany(Kendaraan::class, 'id_jenis', 'id_jenis');
    }
}