<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukVarian extends Model
{
    protected $table = 'produk_varian';
    protected $primaryKey = 'id_varian';
    public $timestamps = false;

    protected $fillable = [
        'id_produk',
        'nama_varian',
        'tambahan_harga',
        'stok_varian',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}

