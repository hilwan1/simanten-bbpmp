<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'role';
    protected $primaryKey = 'id_role';
    public $timestamps = false;

    protected $fillable = [
        'nama_role'
    ];

    /**
     * Relasi many-to-many ke pegawai
     */
    public function pegawai()
    {
        return $this->belongsToMany(Pegawai::class, 'pegawai_role', 'id_role', 'id_pegawai');
    }
    
    /**
     * METHOD TAMBAHAN: Cek apakah role sudah dimiliki pegawai
     */
    public function hasPegawai($pegawaiId)
    {
        return $this->pegawai()->where('pegawai.id_pegawai', $pegawaiId)->exists();
    }
}