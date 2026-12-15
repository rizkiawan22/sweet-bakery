<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\ProdukVarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $produks = Produk::with(['kategori', 'varians'])
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->orderBy('id_produk', 'desc')
            ->paginate(10);

        $kategoris = Kategori::all();

        return view('admin.products', compact('produks', 'kategoris', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk'      => 'required|string|max:100',
            'id_kategori'      => 'required|exists:kategori,id_kategori',
            'harga'            => 'required|numeric|min:1',
            'stok'             => 'required|integer|min:0',
            'deskripsi'        => 'nullable|string',
            'foto'             => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'nama_varian.*'    => 'nullable|string|max:50',
            'tambahan_harga.*' => 'nullable|numeric|min:0',
            'stok_varian.*'    => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $fotoPath = $this->uploadAndCompressImage($request->file('foto'));

            $produk = Produk::create([
                'id_kategori' => $request->id_kategori,
                'id_admin'    => Auth::guard('admin')->id(),
                'nama_produk' => $request->nama_produk,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stok'        => $request->stok,
                'foto'        => $fotoPath,
                'is_unggulan' => $request->has('is_unggulan') ? 1 : 0,
            ]);

            if ($request->filled('nama_varian')) {
                foreach ($request->nama_varian as $index => $namaVarian) {
                    if (!empty(trim($namaVarian))) {
                        ProdukVarian::create([
                            'id_produk'      => $produk->id_produk,
                            'nama_varian'    => $namaVarian,
                            'tambahan_harga' => $request->tambahan_harga[$index] ?? 0,
                            'stok_varian'    => $request->stok_varian[$index] ?? 0,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk dan stok berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk'      => 'required|string|max:100',
            'id_kategori'      => 'required|exists:kategori,id_kategori',
            'harga'            => 'required|numeric|min:1',
            'stok'             => 'required|integer|min:0',
            'deskripsi'        => 'nullable|string',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'nama_varian.*'    => 'nullable|string|max:50',
            'tambahan_harga.*' => 'nullable|numeric|min:0',
            'stok_varian.*'    => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $produk) {
            $fotoPath = $produk->foto;

            if ($request->hasFile('foto')) {
                if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
                    Storage::disk('public')->delete($produk->foto);
                }
                $fotoPath = $this->uploadAndCompressImage($request->file('foto'));
            }

            $produk->update([
                'id_kategori' => $request->id_kategori,
                'nama_produk' => $request->nama_produk,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stok'        => $request->stok,
                'foto'        => $fotoPath,
                'is_unggulan' => $request->has('is_unggulan') ? 1 : 0,
            ]);

            $produk->varians()->delete();
            if ($request->filled('nama_varian')) {
                foreach ($request->nama_varian as $index => $namaVarian) {
                    if (!empty(trim($namaVarian))) {
                        ProdukVarian::create([
                            'id_produk'      => $produk->id_produk,
                            'nama_varian'    => $namaVarian,
                            'tambahan_harga' => $request->tambahan_harga[$index] ?? 0,
                            'stok_varian'    => $request->stok_varian[$index] ?? 0,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk dan stok berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus dari katalog.');
    }

    private function uploadAndCompressImage($file)
    {
        $filename = uniqid('cookie_') . '.' . $file->getClientOriginalExtension();
        $destinationPath = storage_path('app/public/products/' . $filename);

        // Jika ukuran <= 300 KB atau ekstensi GD PHP belum aktif, simpan langsung
        if ($file->getSize() <= 307200 || !function_exists('imagecreatefromjpeg')) {
            $file->storeAs('products', $filename, 'public');
            return 'products/' . $filename;
        }

        // Kompresi otomatis jika > 300 KB menggunakan GD PHP
        $info = getimagesize($file->getPathname());
        $mime = $info['mime'];

        if ($mime === 'image/jpeg') {
            $image = imagecreatefromjpeg($file->getPathname());
            imagejpeg($image, $destinationPath, 65);
            imagedestroy($image);
        } elseif ($mime === 'image/png' && function_exists('imagecreatefrompng')) {
            $image = imagecreatefrompng($file->getPathname());
            imagesavealpha($image, true);
            imagepng($image, $destinationPath, 7);
            imagedestroy($image);
        } else {
            $file->storeAs('products', $filename, 'public');
        }

        return 'products/' . $filename;
    }
}