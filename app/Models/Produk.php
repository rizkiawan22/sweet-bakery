<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'id_admin',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'foto',
        'is_unggulan',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function varians()
    {
        return $this->hasMany(ProdukVarian::class, 'id_produk', 'id_produk');
    }

    public function pesananDetails()
    {
        return $this->hasMany(PesananDetail::class, 'id_produk', 'id_produk');
    }
}

