<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'kode_barang';
    public $timestamps = true;

    // Karena primary key bertipe VARCHAR
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'stock',
        'stat_barang',
        'id_kategori'
    ];

    // Relasi: Barang belongs to Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // Relasi: Barang digunakan pada detail permintaan
    public function detailPermintaan()
    {
        return $this->hasMany(DetailPermintaan::class, 'kode_barang', 'kode_barang');
    }

    // Relasi ke tabel permintaan (jika memang diperlukan)
    public function permintaan()
    {
        return $this->belongsTo(Permintaan::class, 'kode_permintaan', 'kode_permintaan');
    }
}
