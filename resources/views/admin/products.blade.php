@extends('layouts.admin')

@section('title', 'Manajemen Produk')
@section('page_title', 'Manajemen Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2" style="max-width: 360px; width: 100%;">
        <input type="text" name="search" class="form-control rounded-pill px-3" placeholder="Cari nama produk..." value="{{ $search }}">
        <button type="submit" class="btn btn-brown rounded-pill px-3"><i class="bi bi-search"></i></button>
    </form>

    <button type="button" class="btn btn-gold px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
    </button>
</div>

<div class="card-sweet p-4">
    <h5 class="font-serif fw-bold mb-3">Katalog Produk & Stok</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Pokok</th>
                    <th>Varian & Stok</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $produk)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}"
                             class="rounded-3 object-fit-cover" style="width: 60px; height: 60px;">
                    </td>
                    <td>
                        <div class="fw-bold">{{ $produk->nama_produk }}</div>
                        @if($produk->is_unggulan)
                            <span class="badge bg-warning text-dark" style="font-size: 11px;">★ Unggulan</span>
                        @endif
                    </td>
                    <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                    <td class="fw-semibold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td class="small">
                        <div>Standar ({{ $produk->stok }})</div>
                        @foreach($produk->varians as $v)
                            <div class="{{ $v->stok_varian == 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                                {{ $v->nama_varian }} ({{ $v->stok_varian }}){{ $v->stok_varian == 0 ? ' - Habis' : '' }}
                            </div>
                        @endforeach
                    </td>
                    <td>
                        @if($produk->stok > 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Aktif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 rounded-pill">Draft / Habis</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-dark me-1" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $produk->id_produk }}" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('admin.products.destroy', $produk->id_produk) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini dari katalog?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Produk -->
                <div class="modal fade" id="modalEdit{{ $produk->id_produk }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content rounded-4">
                            <form action="{{ route('admin.products.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title font-serif fw-bold">Edit Produk: {{ $produk->nama_produk }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Nama Produk</label>
                                            <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Kategori</label>
                                            <select name="id_kategori" class="form-select" required>
                                                @foreach($kategoris as $kat)
                                                    <option value="{{ $kat->id_kategori }}" {{ $produk->id_kategori == $kat->id_kategori ? 'selected' : '' }}>
                                                        {{ $kat->nama_kategori }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold">Harga Pokok (Rp)</label>
                                            <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold">Stok Induk</label>
                                            <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold">Ganti Foto (Opsional)</label>
                                            <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Deskripsi Rasa & Bahan</label>
                                            <textarea name="deskripsi" class="form-control" rows="2">{{ $produk->deskripsi }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_unggulan" id="unggulanEdit{{ $produk->id_produk }}" {{ $produk->is_unggulan ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="unggulanEdit{{ $produk->id_produk }}">Tampilkan sebagai Produk Unggulan</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="my-2">
                                            <label class="form-label small fw-bold">Varian Kemasan / Rasa</label>
                                            @for($i = 0; $i < 2; $i++)
                                                @php $var = $produk->varians[$i] ?? null; @endphp
                                                <div class="row g-2 mb-2">
                                                    <div class="col-5">
                                                        <input type="text" name="nama_varian[]" class="form-control form-control-sm" placeholder="Contoh: Toples 300g" value="{{ $var->nama_varian ?? '' }}">
                                                    </div>
                                                    <div class="col-4">
                                                        <input type="number" name="tambahan_harga[]" class="form-control form-control-sm" placeholder="Tambahan Harga (Rp)" value="{{ $var->tambahan_harga ?? 0 }}">
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="number" name="stok_varian[]" class="form-control form-control-sm" placeholder="Stok" value="{{ $var->stok_varian ?? 0 }}">
                                                    </div>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-brown">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data produk cookies. Klik "+ Tambah Produk Baru" untuk menambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $produks->links() }}
    </div>
</div>

<!-- Modal Tambah Produk Baru -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold">Tambah Produk Cookies Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Double Choco Cookies" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Harga Pokok (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="35000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Stok Induk</label>
                            <input type="number" name="stok" class="form-control" placeholder="15" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Foto Produk (JPG/PNG)</label>
                            <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Rasa & Bahan</label>
                            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Cookies cokelat premium dengan mentega berkualitas..."></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_unggulan" id="unggulanTambah">
                                <label class="form-check-label small" for="unggulanTambah">Tampilkan sebagai Produk Unggulan</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-2">
                            <label class="form-label small fw-bold">Opsi Varian (Opsional)</label>
                            <div class="row g-2 mb-2">
                                <div class="col-5">
                                    <input type="text" name="nama_varian[]" class="form-control form-control-sm" placeholder="Varian 1 (misal: Toples 300g)">
                                </div>
                                <div class="col-4">
                                    <input type="number" name="tambahan_harga[]" class="form-control form-control-sm" placeholder="Tambahan Harga (Rp)" value="0">
                                </div>
                                <div class="col-3">
                                    <input type="number" name="stok_varian[]" class="form-control form-control-sm" placeholder="Stok" value="0">
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-5">
                                    <input type="text" name="nama_varian[]" class="form-control form-control-sm" placeholder="Varian 2 (misal: Kemasan Box)">
                                </div>
                                <div class="col-4">
                                    <input type="number" name="tambahan_harga[]" class="form-control form-control-sm" placeholder="Tambahan Harga (Rp)" value="0">
                                </div>
                                <div class="col-3">
                                    <input type="number" name="stok_varian[]" class="form-control form-control-sm" placeholder="Stok" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brown">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection