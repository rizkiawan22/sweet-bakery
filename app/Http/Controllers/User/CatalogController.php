<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::whereRaw('LOWER(nama_kategori) != ?', ['artisan'])
            ->whereRaw('LOWER(slug) != ?', ['artisan'])
            ->get();
        $kategoriSlug = $request->input('kategori');

        $produkTerbaru = Produk::with('kategori')
            ->when($kategoriSlug, function ($query, $slug) {
                $query->whereHas('kategori', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                });
            })
            ->orderBy('id_produk', 'desc')
            ->limit(4)
            ->get();

        $produkUnggulan = Produk::with('kategori')
            ->where('is_unggulan', 1)
            ->orderBy('id_produk', 'desc')
            ->limit(4)
            ->get();

        // Fallback jika belum ada produk yang ditandai unggulan agar section Produk Terlaris tetap terisi
        if ($produkUnggulan->isEmpty()) {
            $produkUnggulan = Produk::with('kategori')->orderBy('id_produk', 'desc')->limit(2)->get();
        }

        return view('customer.home', compact('kategoris', 'kategoriSlug', 'produkTerbaru', 'produkUnggulan'));
    }

    public function catalog(Request $request)
    {
        $kategoris = Kategori::whereRaw('LOWER(nama_kategori) != ?', ['artisan'])
            ->whereRaw('LOWER(slug) != ?', ['artisan'])
            ->get();
        $kategoriSlug = $request->input('kategori');
        $keyword = $request->input('q');

        $produks = Produk::with(['kategori', 'varians'])
            ->when($kategoriSlug, function ($query, $slug) {
                $query->whereHas('kategori', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                });
            })
            ->when($keyword, function ($query, $keyword) {
                $query->where('nama_produk', 'like', "%{$keyword}%");
            })
            ->orderBy('id_produk', 'desc')
            ->paginate(9);

        $produkTerlaris = Produk::with('kategori')
            ->where('is_unggulan', 1)
            ->orderBy('id_produk', 'desc')
            ->limit(2)
            ->get();

        if ($produkTerlaris->isEmpty()) {
            $produkTerlaris = Produk::with('kategori')->orderBy('id_produk', 'desc')->limit(2)->get();
        }

        return view('customer.catalog', compact('produks', 'kategoris', 'kategoriSlug', 'keyword', 'produkTerlaris'));
    }

    public function show($id)
    {
        $produk = Produk::with(['kategori', 'varians'])->findOrFail($id);
        return view('customer.detail', compact('produk'));
    }
}