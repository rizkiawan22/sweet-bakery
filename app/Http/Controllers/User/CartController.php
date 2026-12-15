<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\ProdukVarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = Keranjang::with(['produk', 'varian'])
            ->where('id_pelanggan', Auth::guard('web')->id())
            ->orderBy('id_keranjang', 'asc')
            ->get();

        $subtotal = $items->sum(function ($item) {
            $hargaDasar = $item->produk->harga ?? 0;
            $tambahan = $item->varian->tambahan_harga ?? 0;
            return ($hargaDasar + $tambahan) * $item->jumlah;
        });

        return view('customer.cart', compact('items', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produk,id_produk',
            'id_varian' => 'nullable|exists:produk_varian,id_varian',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->id_produk);
        $stokTersedia = $request->id_varian
            ? ProdukVarian::findOrFail($request->id_varian)->stok_varian
            : $produk->stok;

        $existing = Keranjang::where('id_pelanggan', Auth::guard('web')->id())
            ->where('id_produk', $request->id_produk)
            ->where('id_varian', $request->id_varian)
            ->first();

        $totalQty = ($existing ? $existing->jumlah : 0) + $request->jumlah;

        if ($totalQty > $stokTersedia) {
            return back()->with('error', 'Maaf, stok produk tidak mencukupi atau habis (sisa stok: ' . $stokTersedia . ').');
        }

        if ($existing) {
            $existing->update(['jumlah' => $totalQty]);
        } else {
            Keranjang::create([
                'id_pelanggan' => Auth::guard('web')->id(),
                'id_produk'    => $request->id_produk,
                'id_varian'    => $request->id_varian,
                'jumlah'       => $request->jumlah,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cookies berhasil ditambahkan ke keranjang.');
    }

    public function updateQty(Request $request, $id)
    {
        $item = Keranjang::with(['produk', 'varian'])
            ->where('id_pelanggan', Auth::guard('web')->id())
            ->findOrFail($id);

        $stokTersedia = $item->varian ? $item->varian->stok_varian : $item->produk->stok;

        if ($request->input('action') === 'increment') {
            $newQty = $item->jumlah + 1;
        } elseif ($request->input('action') === 'decrement') {
            $newQty = $item->jumlah - 1;
        } else {
            $newQty = (int) $request->jumlah;
        }

        if ($newQty <= 0) {
            $item->delete();
            return back()->with('success', 'Item dihapus dari keranjang.');
        }

        if ($newQty > $stokTersedia) {
            return back()->with('error', 'Jumlah melebihi sisa stok tersedia (' . $stokTersedia . ' pcs).');
        }

        $item->update(['jumlah' => $newQty]);
        return back();
    }

    public function remove($id)
    {
        Keranjang::where('id_pelanggan', Auth::guard('web')->id())
            ->where('id_keranjang', $id)
            ->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}