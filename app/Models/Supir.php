<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supir extends Model
{
    use HasFactory;

    protected $table = 'supir';
    protected $primaryKey = 'id_supir';

    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id_supir',
        'nama_supir'
    ];

    public function peminjamanDetail()
    {
        return $this->hasMany(PeminjamanDetail::class, 'id_supir', 'id_supir');
    }

    public function peminjaman()
    {
        return $this->belongsToMany(
            Peminjaman::class,
            'peminjaman_detail',
            'id_supir',
            'id_peminjaman'
        );
    }
}