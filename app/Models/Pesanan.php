<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'no_pesanan',
        'id_pelanggan',
        'tanggal_pesan',
        'total_produk',
        'ongkir',
        'total_bayar',
        'metode_pembayaran',
        'status_pesanan',
        'alamat_pengiriman',
        'kota_kabupaten',
        'provinsi',
        'kode_pos',
        'kurir_layanan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function details()
    {
        return $this->hasMany(PesananDetail::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }
}

