<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private array $provinsiPulauJawa = [
        'Banten',
        'DKI Jakarta',
        'Jawa Barat',
        'Jawa Tengah',
        'DI Yogyakarta',
        'Jawa Timur',
    ];

    public function index()
    {
        $pelanggan = Auth::guard('web')->user();
        $items = Keranjang::with(['produk', 'varian'])
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('catalog.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $subtotal = $items->sum(function ($item) {
            return (($item->produk->harga ?? 0) + ($item->varian->tambahan_harga ?? 0)) * $item->jumlah;
        });

        $ongkir = $subtotal >= 150000 ? 0 : 20000;
        $provinsis = $this->provinsiPulauJawa;

        return view('customer.checkout', compact('pelanggan', 'items', 'subtotal', 'ongkir', 'provinsis'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string',
            'kota_kabupaten'    => 'required|string|max:100',
            'provinsi'          => 'required|string|max:50',
            'kode_pos'          => 'required|string|max:10',
            'kurir_layanan'     => 'required|string|max:50',
            'metode_pembayaran' => 'required|in:transfer,ewallet,cod',
        ]);

        if (!in_array($request->provinsi, $this->provinsiPulauJawa)) {
            return back()->withInput()->with('error', 'Pengiriman saat ini hanya melayani wilayah darat Pulau Jawa untuk menjaga kualitas cookies.');
        }

        $pelangganId = Auth::guard('web')->id();
        $items = Keranjang::with(['produk', 'varian'])->where('id_pelanggan', $pelangganId)->get();

        if ($items->isEmpty()) {
            return redirect()->route('catalog.index');
        }

        $pesanan = DB::transaction(function () use ($request, $pelangganId, $items) {
            $totalProduk = $items->sum(function ($item) {
                return (($item->produk->harga ?? 0) + ($item->varian->tambahan_harga ?? 0)) * $item->jumlah;
            });

            $ongkir = $totalProduk >= 150000 ? 0 : 20000;
            $totalBayar = $totalProduk + $ongkir;

            $urutanHarian = Pesanan::whereDate('tanggal_pesan', today())->count() + 1;
            $noPesanan = 'ORD-' . now()->format('Ymd') . '-' . str_pad($urutanHarian, 3, '0', STR_PAD_LEFT);

            $statusAwal = $request->metode_pembayaran === 'cod' ? 'Diproses' : 'Menunggu Pembayaran';

            $pesanan = Pesanan::create([
                'no_pesanan'        => $noPesanan,
                'id_pelanggan'      => $pelangganId,
                'tanggal_pesan'     => now(),
                'total_produk'      => $totalProduk,
                'ongkir'            => $ongkir,
                'total_bayar'       => $totalBayar,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pesanan'    => $statusAwal,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'kota_kabupaten'    => $request->kota_kabupaten,
                'provinsi'          => $request->provinsi,
                'kode_pos'          => $request->kode_pos,
                'kurir_layanan'     => $request->kurir_layanan,
            ]);

            foreach ($items as $item) {
                $hargaSatuan = ($item->produk->harga ?? 0) + ($item->varian->tambahan_harga ?? 0);
                PesananDetail::create([
                    'id_pesanan'   => $pesanan->id_pesanan,
                    'id_produk'    => $item->id_produk,
                    'id_varian'    => $item->id_varian,
                    'harga_satuan' => $hargaSatuan,
                    'jumlah'       => $item->jumlah,
                    'subtotal'     => $hargaSatuan * $item->jumlah,
                ]);
            }

            Keranjang::where('id_pelanggan', $pelangganId)->delete();

            return $pesanan;
        });

        if ($pesanan->metode_pembayaran !== 'cod') {
            return redirect()->route('payment.create', $pesanan->id_pesanan)
                ->with('success', "Pesanan berhasil dibuat ({$pesanan->no_pesanan}). Silakan unggah bukti pembayaran.");
        }

        return redirect()->route('orders.history')
            ->with('success', "Pesanan COD ({$pesanan->no_pesanan}) berhasil dibuat dan sedang diproses!");
    }
}