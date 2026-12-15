<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\Pelanggan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk      = Produk::count();
        $perluVerifikasi  = Pesanan::where('status_pesanan', 'Menunggu Verifikasi')->count();
        $pesananDiproses  = Pesanan::where('status_pesanan', 'Diproses')->count();
        $totalPelanggan   = Pelanggan::count();
        $pesananTerbaru   = Pesanan::with('pelanggan')
                                ->orderBy('tanggal_pesan', 'desc')
                                ->limit(5)
                                ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'perluVerifikasi',
            'pesananDiproses',
            'totalPelanggan',
            'pesananTerbaru'
        ));
    }
}