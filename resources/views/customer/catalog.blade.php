<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Cookies - Sweet Bakery</title>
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
        .cat-pill {
            border-radius: 999px;
            padding: 6px 20px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--sb-brown);
        }
        .cat-pill.active {
            background-color: var(--sb-brown);
            color: #FFFDF9;
        }
        .cat-pill:not(.active) {
            background-color: var(--sb-card);
            color: var(--sb-brown);
        }
        .catalog-card {
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 6px 18px rgba(62, 35, 22, 0.05);
            transition: transform 0.15s ease;
        }
        .catalog-card:hover {
            transform: translateY(-2px);
        }
        .stock-badge {
            background-color: #F7EFE0;
            color: var(--sb-brown);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
        }
        .btn-gold {
            background-color: var(--sb-gold);
            color: var(--sb-brown-dark);
            font-weight: 700;
            border: none;
            border-radius: 8px;
            font-size: 13px;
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
        .bestseller-section {
            background-color: #4A3226;
            color: #FFFDF9;
        }
        .bestseller-card {
            background-color: var(--sb-card);
            color: var(--sb-brown);
            border-radius: 14px;
            padding: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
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
                @if($kategoriSlug)
                    <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                @endif
                <i class="bi bi-search text-muted small me-2"></i>
                <input type="text" name="q" class="form-control p-0 w-100" placeholder="Cari cookies favoritmu..." value="{{ $keyword }}">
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

<!-- Filter Kategori & Grid Katalog -->
<section class="py-5">
    <div class="container" style="max-width: 980px;">
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
            <a href="{{ route('catalog.index', ['q' => $keyword]) }}" class="cat-pill {{ !$kategoriSlug ? 'active' : '' }}">
                Semua
            </a>
            @foreach($kategoris as $kat)
                <a href="{{ route('catalog.index', ['kategori' => $kat->slug, 'q' => $keyword]) }}"
                   class="cat-pill {{ $kategoriSlug == $kat->slug ? 'active' : '' }}">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse($produks as $produk)
                <div class="col-md-4">
                    <div class="catalog-card h-100 d-flex flex-column">
                        <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}"
                             class="w-100 rounded-3 mb-3" style="height: 175px; object-fit: cover;">

                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h6 class="fw-bold mb-0" style="font-size: 14px;">{{ $produk->nama_produk }}</h6>
                            <span class="small fw-semibold text-nowrap" style="font-size: 12px;">
                                <span class="text-warning">&#9733;</span> 4,9
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold" style="font-size: 13px;">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            <span class="stock-badge">{{ $produk->stok }} Stok</span>
                        </div>

                        <a href="{{ route('catalog.show', $produk->id_produk) }}" class="btn btn-gold w-100 py-2 mt-auto">
                            Beli Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted small">
                    Belum ada produk cookies yang cocok dengan filter atau pencarian ini.
                </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $produks->appends(request()->query())->links() }}
        </div>
    </div>
</section>

<!-- Produk Terlaris -->
<section class="bestseller-section py-5">
    <div class="container" style="max-width: 980px;">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                <h3 class="font-serif fw-bold mb-2">Produk Terlaris</h3>
                <p class="small opacity-75 mb-0" style="line-height: 1.7;">
                    Produk unggulan dan terlaris kami bulan ini. Dibuat dengan bahan premium dan detail yang sempurna, tidak heran jika produk ini menjadi favorit banyak orang. Miliki segera dan rasakan sendiri perbedaannya.
                </p>
            </div>

            <div class="col-md-7">
                <div class="row g-3">
                    @foreach($produkTerlaris as $best)
                        <div class="col-6">
                            <a href="{{ route('catalog.show', $best->id_produk) }}" class="text-decoration-none">
                                <div class="bestseller-card h-100">
                                    <img src="{{ asset('storage/' . $best->foto) }}" alt="{{ $best->nama_produk }}"
                                         class="w-100 rounded-3 mb-2" style="height: 125px; object-fit: cover;">
                                    <div class="fw-bold text-center text-truncate" style="font-size: 13px;">
                                        {{ $best->nama_produk }}
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center gap-2 mt-1" style="font-size: 11px;">
                                        <span class="fw-bold">Rp {{ number_format($best->harga, 0, ',', '.') }}</span>
                                        <span class="text-warning">&#9733;</span>
                                        <span class="text-muted">4,9</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>