<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    /**
     * Nama tabel
     */
    protected $table = 'admins';

    /**
     * Primary key
     */
    protected $primaryKey = 'id';

    /**
     * Incrementing ID
     */
    public $incrementing = true;

    /**
     * Tipe primary key
     */
    protected $keyType = 'int';

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'username',
        'email',
        'nama_lengkap',
        'nip',
        'password',
    ];

    /**
     * Kolom yang disembunyikan
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Cast kolom
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
