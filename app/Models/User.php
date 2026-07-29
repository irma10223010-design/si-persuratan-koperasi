<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'departemen',
        'id_pegawai',
        'email',
        'no_telp',
        'foto_profil',
        'status',
        'last_login',
        'tanggal_dibuat',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}