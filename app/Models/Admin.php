<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin';

    // Penting: primary key di tabel adalah 'id_admin', bukan default 'id'
    protected $primaryKey = 'id_admin';
    // id_admin adalah auto-increment bigint, jadi biarkan incrementing=true (default) dan keyType='int' (default)

    protected $fillable = [
        'username', 'password',
    ];

    protected $hidden = [
        'password',
    ];


}
