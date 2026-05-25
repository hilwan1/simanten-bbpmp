<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    public $timestamps = false;
    
    protected $fillable = [
        'nama_lengkap',
        'nip',
        'email',
        'no_hp',
        'id_timker'
    ];

    public function timKerja()
    {
        return $this->belongsTo(TimKerja::class, 'id_timker', 'id_timker');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'pegawai_role', 'id_pegawai', 'id_role');
    }

    public function hasRole($roleName)
    {
        return $this->roles()->where('nama_role', $roleName)->exists();
    }

    public function hasAnyRole($roles)
    {
        return $this->roles()->whereIn('nama_role', $roles)->exists();
    }
    
    public function permintaan()
    {
        return $this->hasMany(Permintaan::class, 'id_pegawai');
    }
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_pegawai', 'id_pegawai');
    }
}