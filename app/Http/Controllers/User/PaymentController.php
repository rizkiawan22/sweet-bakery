<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create($id)
    {
        $pesanan = Pesanan::where('id_pelanggan', Auth::guard('web')->id())
            ->findOrFail($id);

        return view('customer.payment', compact('pesanan'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'bank_pengirim' => 'required|string|max:50',
            'nama_pengirim' => 'required|string|max:100',
            'jumlah_bayar'  => 'required|numeric|min:1',
            'bukti_bayar'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'bukti_bayar.max'   => 'Format berkas harus JPG/PNG dengan ukuran maksimal 2 MB.',
            'bukti_bayar.mimes' => 'Format berkas harus JPG/PNG dengan ukuran maksimal 2 MB.',
        ]);

        $pesanan = Pesanan::where('id_pelanggan', Auth::guard('web')->id())->findOrFail($id);

        DB::transaction(function () use ($request, $pesanan) {
            $path = $request->file('bukti_bayar')->store('payments', 'public');

            Pembayaran::updateOrCreate(
                ['id_pesanan' => $pesanan->id_pesanan],
                [
                    'id_pelanggan'      => Auth::guard('web')->id(),
                    'bank_pengirim'     => $request->bank_pengirim,
                    'nama_pengirim'     => $request->nama_pengirim,
                    'jumlah_bayar'      => $request->jumlah_bayar,
                    'tanggal_bayar'     => now(),
                    'bukti_bayar'       => $path,
                    'status_verifikasi' => 'Menunggu',
                    'catatan_admin'     => null,
                ]
            );

            $pesanan->update(['status_pesanan' => 'Menunggu Verifikasi']);
        });

        return redirect()->route('orders.history')
            ->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }
}