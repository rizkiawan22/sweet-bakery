<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderHistoryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $pesanans = Pesanan::with(['pelanggan', 'details.produk', 'details.varian', 'pembayaran'])
            ->where('id_pelanggan', Auth::guard('web')->id())
            ->when($status, function ($query, $status) {
                if ($status === 'Diproses') {
                    $query->whereIn('status_pesanan', [
                        'Menunggu Pembayaran',
                        'Menunggu Verifikasi',
                        'Diproses',
                        'Dikirim',
                    ]);
                } elseif ($status === 'Selesai') {
                    $query->whereIn('status_pesanan', ['Selesai', 'Dibatalkan']);
                } else {
                    $query->where('status_pesanan', $status);
                }
            })
            ->orderBy('tanggal_pesan', 'desc')
            ->get();

        return view('customer.history', compact('pesanans', 'status'));
    }

    public function invoice($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'details.produk', 'details.varian', 'pembayaran'])
            ->where('id_pelanggan', Auth::guard('web')->id())
            ->findOrFail($id);

        return view('admin.invoice', compact('pesanan'));
    }
}