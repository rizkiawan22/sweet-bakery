<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\ProdukVarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $pesanans = Pesanan::with(['pelanggan', 'pembayaran', 'details.produk'])
            ->when($status, function ($query, $status) {
                $query->where('status_pesanan', $status);
            })
            ->when($search, function ($query, $search) {
                $query->where('no_pesanan', 'like', "%{$search}%")
                      ->orWhereHas('pelanggan', function ($q) use ($search) {
                          $q->where('nama_pelanggan', 'like', "%{$search}%");
                      });
            })
            ->orderBy('tanggal_pesan', 'desc')
            ->paginate(10);

        return view('admin.orders', compact('pesanans', 'status', 'search'));
    }

    public function verifyPayment(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:Valid,Ditolak',
            'catatan_admin'     => 'nullable|string|max:255',
        ]);

        $pesanan = Pesanan::with(['pembayaran', 'details'])->findOrFail($id);

        if (!$pesanan->pembayaran) {
            return back()->with('error', 'Data bukti pembayaran tidak ditemukan.');
        }

        DB::transaction(function () use ($request, $pesanan) {
            $statusVerif = $request->status_verifikasi;

            $pesanan->pembayaran->update([
                'status_verifikasi' => $statusVerif,
                'id_admin'          => Auth::guard('admin')->id(),
                'catatan_admin'     => $request->catatan_admin,
                'verified_at'       => now(),
            ]);

            if ($statusVerif === 'Valid') {
                $pesanan->update(['status_pesanan' => 'Diproses']);

                // Kurangi stok varian & stok induk otomatis saat pembayaran valid (Algo_P4_2)
                foreach ($pesanan->details as $detail) {
                    if ($detail->id_varian) {
                        ProdukVarian::where('id_varian', $detail->id_varian)
                            ->decrement('stok_varian', $detail->jumlah);
                    }
                    Produk::where('id_produk', $detail->id_produk)
                        ->decrement('stok', $detail->jumlah);
                }
            } else {
                $pesanan->update(['status_pesanan' => 'Menunggu Pembayaran']);
            }
        });

        return back()->with('success', 'Status verifikasi pembayaran berhasil diperbarui.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:Menunggu Pembayaran,Menunggu Verifikasi,Diproses,Dikirim,Selesai,Dibatalkan',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update(['status_pesanan' => $request->status_pesanan]);

        return back()->with('success', 'Status pengiriman pesanan berhasil diperbarui.');
    }

    public function printInvoice($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'details.produk', 'details.varian', 'pembayaran'])
            ->findOrFail($id);

        return view('admin.invoice', compact('pesanan'));
    }
}