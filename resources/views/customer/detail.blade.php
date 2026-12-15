<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} - Sweet Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sb-cream: #FAF6F0;
            --sb-card: #FFFDF9;
            --sb-soft: #F3ECE0;
            --sb-brown: #3E2316;
            --sb-brown-dark: #28150C;
            --sb-gold: #D9A426;
            --sb-border: #E8DEC8;
        }
        body {
            background-color: var(--sb-cream);
            color: var(--sb-brown);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-serif { font-family: 'Playfair Display', serif; }
        .navbar-sweet {
            background-color: var(--sb-card);
            border-bottom: 1px solid var(--sb-border);
        }
        .search-pill {
            background-color: var(--sb-soft);
            border: 1px solid var(--sb-border);
            border-radius: 999px;
            padding: 4px 14px;
        }
        .search-pill input {
            background: transparent;
            border: none;
            box-shadow: none;
            font-size: 13px;
        }
        .search-pill input:focus {
            background: transparent;
            box-shadow: none;
        }
        .btn-gold {
            background-color: var(--sb-gold);
            color: var(--sb-brown-dark);
            font-weight: 700;
            border: none;
            border-radius: 8px;
        }
        .btn-gold:hover {
            background-color: #c2901c;
            color: var(--sb-brown-dark);
        }
        .btn-brown {
            background-color: var(--sb-brown);
            color: #FFFDF9;
            font-weight: 600;
            border: none;
            border-radius: 999px;
        }
        .btn-brown:hover {
            background-color: var(--sb-brown-dark);
            color: #FFFDF9;
        }
        .product-photo-box {
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(62, 35, 22, 0.06);
        }
        .variant-pill {
            border-radius: 999px;
            padding: 7px 18px;
            font-size: 13px;
            font-weight: 600;
            border: 1.5px solid var(--sb-brown);
            background-color: var(--sb-card);
            color: var(--sb-brown);
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .variant-pill.active {
            background-color: var(--sb-brown);
            color: #FFFDF9;
        }
        .variant-pill:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
        .qty-box {
            display: inline-flex;
            align-items: center;
            border: 1.5px solid #D8CBB8;
            border-radius: 8px;
            background-color: var(--sb-card);
            height: 42px;
        }
        .qty-btn {
            border: none;
            background: transparent;
            width: 34px;
            height: 100%;
            font-weight: 700;
            color: var(--sb-brown);
            cursor: pointer;
        }
        .qty-input {
            width: 44px;
            border: none;
            background: transparent;
            text-align: center;
            font-weight: 700;
            color: var(--sb-brown);
            padding: 0;
        }
        .qty-input:focus { outline: none; }
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-sweet sticky-top py-2">
    <div class="container d-flex align-items-center justify-content-between gap-4">
        <a class="navbar-brand d-flex align-items-center m-0 py-0 text-decoration-none flex-shrink-0" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-sweet-bakery.png') }}" alt="Sweet Bakery"
                 style="height: 44px; width: auto; object-fit: contain;">
        </a>

        <div class="d-none d-lg-flex align-items-center gap-4 small fw-semibold text-nowrap">
            <a href="{{ route('home') }}" class="text-decoration-none text-muted py-1">Beranda</a>
            <a href="{{ route('catalog.index') }}" class="text-decoration-none py-1 border-bottom border-2"
               style="color: var(--sb-brown); border-color: var(--sb-gold) !important;">Katalog</a>
            <a href="{{ route('orders.history') }}" class="text-decoration-none text-muted py-1">Riwayat</a>
            <a href="{{ route('home') }}#tentang-kami" class="text-decoration-none text-muted py-1">Tentang Kami</a>
        </div>

        <div class="d-flex align-items-center gap-4 flex-nowrap">
            <form action="{{ route('catalog.index') }}" method="GET" class="d-none d-md-flex align-items-center search-pill" style="width: 225px;">
                <i class="bi bi-search text-muted small me-2"></i>
                <input type="text" name="q" class="form-control p-0 w-100" placeholder="Cari cookies favoritmu...">
            </form>

            <a href="{{ route('cart.index') }}" class="text-decoration-none d-inline-flex align-items-center justify-content-center flex-shrink-0"
               style="color: var(--sb-brown); width: 36px; height: 36px;" title="Keranjang">
                <i class="bi bi-cart3 fs-5"></i>
            </a>

            <div class="vr d-none d-sm-block" style="height: 22px; opacity: 0.2;"></div>

            @auth('web')
                <div class="d-flex align-items-center gap-3 text-nowrap">
                    <a href="{{ route('customer.profile') }}"
                       class="text-decoration-none d-inline-flex align-items-center gap-2 small fw-semibold"
                       style="color: var(--sb-brown);" title="Profil Saya">
                        <i class="bi bi-person-circle fs-4" style="color: #181818;"></i>
                        @php
                        $userPelanggan = auth('web')->user();
                        $bagianNama = explode(' ', trim($userPelanggan->nama_pelanggan ?? ''));
                        $namaDepan = $bagianNama[0] !== '' ? \Illuminate\Support\Str::title($bagianNama[0]) : 'Pelanggan';
                        @endphp
                        <span>Hai, {{ $namaDepan }}</span>
                    </a>
                    <form action="{{ route('customer.logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1"
                                style="font-size: 12px; border-width: 1.5px;">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('customer.login') }}" class="btn btn-sm btn-brown px-4 py-1 text-nowrap" style="font-size: 12px;">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</nav>

<!-- Konten Detail Produk -->
<section class="py-4 py-md-5">
    <div class="container" style="max-width: 980px;">
        <div class="mb-4">
            <a href="{{ route('catalog.index') }}" class="btn btn-gold px-4 py-2 small">
                Kembali
            </a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger small">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success small">{{ session('success') }}</div>
        @endif

        @php
            $stokAwal = $produk->varians->first()->stok_varian ?? $produk->stok;
            $hargaAwal = $produk->harga + ($produk->varians->first()->tambahan_harga ?? 0);
            $varianAwalId = $produk->varians->first()->id_varian ?? '';
        @endphp

        <div class="row g-4 g-md-5 align-items-start">
            <!-- Foto Produk -->
            <div class="col-md-6">
                <div class="product-photo-box">
                    <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}"
                         class="w-100" style="height: 410px; object-fit: cover;">
                </div>
            </div>

            <!-- Informasi & Form Keranjang -->
            <div class="col-md-6">
                <h1 class="font-serif fw-bold mb-2" style="font-size: 2.1rem; color: var(--sb-brown);">
                    {{ $produk->nama_produk }}
                </h1>

                <div class="d-flex align-items-center gap-2 mb-2 small fw-semibold">
                    <span class="text-warning fs-6">&#9733;</span>
                    <span>4,9</span>
                    <span class="text-muted fw-normal">(51 Ulasan)</span>
                </div>

                <div id="harga-tampil" class="fw-bold fs-3 mb-3" style="color: var(--sb-brown);">
                    Rp {{ number_format($hargaAwal, 0, ',', '.') }}
                </div>

                <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.65;">
                    {{ $produk->deskripsi ?? 'Cookies buatan rumahan yang dipanggang hangat dan segar setiap hari dengan bahan pilihan.' }}
                </p>

                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                    <input type="hidden" name="id_varian" id="input-id-varian" value="{{ $varianAwalId }}">

                    <!-- Pilih Varian -->
                    <div class="mb-3">
                        <div class="small fw-bold mb-2">Pilih Varian</div>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($produk->varians as $index => $varian)
                                @php
                                    $hargaVarian = $produk->harga + $varian->tambahan_harga;
                                @endphp
                                <button type="button"
                                        class="variant-pill {{ $index === 0 ? 'active' : '' }}"
                                        data-id="{{ $varian->id_varian }}"
                                        data-harga="{{ $hargaVarian }}"
                                        data-stok="{{ $varian->stok_varian }}"
                                        {{ $varian->stok_varian <= 0 ? 'disabled' : '' }}
                                        onclick="pilihVarian(this)">
                                    {{ $varian->nama_varian }}
                                </button>
                            @empty
                                <button type="button"
                                        class="variant-pill active"
                                        data-id=""
                                        data-harga="{{ $produk->harga }}"
                                        data-stok="{{ $produk->stok }}"
                                        onclick="pilihVarian(this)">
                                    Standar
                                </button>
                            @endforelse
                        </div>
                    </div>

                    <!-- Sisa Stok -->
                    <div class="small fw-bold mb-3">
                        Sisa Stok: <span id="stok-tampil">{{ $stokAwal }}</span> pcs
                    </div>

                    <!-- Kuantitas & Tombol Tambah Keranjang -->
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                        <div class="qty-box">
                            <button type="button" class="qty-btn" onclick="ubahQty(-1)">&minus;</button>
                            <input type="number" name="jumlah" id="input-jumlah" class="qty-input"
                                   value="1" min="1" max="{{ max(1, $stokAwal) }}" required>
                            <button type="button" class="qty-btn" onclick="ubahQty(1)">+</button>
                        </div>

                        <button type="submit" class="btn btn-gold px-4 py-2 d-inline-flex align-items-center gap-2"
                                style="height: 42px;" {{ $stokAwal <= 0 ? 'disabled' : '' }}>
                            <span>Tambah Keranjang</span>
                            <i class="bi bi-cart3"></i>
                        </button>
                    </div>

                    <!-- Info Pengiriman -->
                    <div class="d-flex align-items-center gap-2 small fw-semibold" style="color: var(--sb-brown);">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white"
                              style="width: 18px; height: 18px; background-color: var(--sb-brown); font-size: 11px;">
                            <i class="bi bi-check"></i>
                        </span>
                        <span>Pengiriman khusus Pulau Jawa</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function pilihVarian(btn) {
        document.querySelectorAll('.variant-pill').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');

        const idVarian = btn.getAttribute('data-id');
        const harga = btn.getAttribute('data-harga');
        const stok = parseInt(btn.getAttribute('data-stok'), 10) || 0;

        document.getElementById('input-id-varian').value = idVarian;
        document.getElementById('harga-tampil').textContent = formatRupiah(harga);
        document.getElementById('stok-tampil').textContent = stok;

        const inputQty = document.getElementById('input-jumlah');
        inputQty.max = Math.max(1, stok);
        if (parseInt(inputQty.value, 10) > stok && stok > 0) {
            inputQty.value = stok;
        }
    }

    function ubahQty(delta) {
        const inputQty = document.getElementById('input-jumlah');
        const maxStok = parseInt(inputQty.max, 10) || 1;
        let current = parseInt(inputQty.value, 10) || 1;
        let next = current + delta;

        if (next < 1) next = 1;
        if (next > maxStok) next = maxStok;

        inputQty.value = next;
    }
</script>

</body>
</html>