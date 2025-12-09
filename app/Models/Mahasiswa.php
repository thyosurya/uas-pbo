<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Mahasiswa extends Authenticatable
{
    use Notifiable;

    protected $guard = 'mahasiswa';

    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim', 'nama', 'prodi', 'angkatan', 'email', 'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function username(){
        return 'nim';
    }

    public function prestasi(){
        return $this->hasMany(\App\Models\Prestasi::class, 'nim', 'nim');
    }
}
