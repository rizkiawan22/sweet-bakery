<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nama_admin',
        'email',
        'password',
        'no_hp',
    ];

    protected $hidden = [
        'password',
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class, 'id_admin', 'id_admin');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_admin', 'id_admin');
    }
}

