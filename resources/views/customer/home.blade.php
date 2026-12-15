<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Bakery - Cookies Segar Buatan Rumahan</title>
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
        .top-promo {
            background-color: var(--sb-brown-dark);
            color: #FFFDF9;
            font-size: 12px;
            padding: 6px 12px;
            text-align: center;
        }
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
        .hero-banner {
            background: linear-gradient(rgba(35, 18, 9, 0.58), rgba(35, 18, 9, 0.58)),
                        url('https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1400&q=80') center/cover;
            min-height: 360px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #FFFDF9;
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
            border-radius: 8px;
        }
        .btn-brown:hover {
            background-color: var(--sb-brown-dark);
            color: #FFFDF9;
        }
        .cat-pill {
            border-radius: 999px;
            padding: 6px 18px;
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
        .just-in-banner {
            background-color: var(--sb-soft);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            border: 1px solid var(--sb-border);
        }
        .cookie-card {
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(62, 35, 22, 0.05);
            position: relative;
        }
        .badge-new {
            position: absolute;
            top: 12px;
            left: 12px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: var(--sb-brown);
            color: #FFFDF9;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 0.5px;
        }
        .feature-box {
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 14px;
            padding: 18px 12px;
            text-align: center;
            height: 100%;
        }
        .bestseller-strip {
            background-color: var(--sb-soft);
            border-top: 1px solid var(--sb-border);
            border-bottom: 1px solid var(--sb-border);
        }
        .footer-sweet {
            background-color: var(--sb-brown-dark);
            color: #FFFDF9;
        }
    </style>
</head>
<body>

<!-- Top Promo Bar -->
<div class="top-promo">
    Gratis Ongkir se-Jawa untuk pembelian di atas Rp150.000! Gunakan kode: <strong>COOKIESENANG</strong>
</div>

<!-- Navbar -->
<nav class="navbar navbar-sweet sticky-top py-2">
    <div class="container d-flex align-items-center justify-content-between gap-4">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center m-0 py-0 text-decoration-none flex-shrink-0" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-sweet-bakery.png') }}" alt="Sweet Bakery"
                 style="height: 44px; width: auto; object-fit: contain;">
        </a>

        <!-- Menu Tengah -->
        <div class="d-none d-lg-flex align-items-center gap-4 small fw-semibold text-nowrap">
            <a href="{{ route('home') }}" class="text-decoration-none py-1 border-bottom border-2"
               style="color: var(--sb-brown); border-color: var(--sb-gold) !important;">Beranda</a>
            <a href="{{ route('catalog.index') }}" class="text-decoration-none text-muted py-1">Katalog</a>
            <a href="{{ route('orders.history') }}" class="text-decoration-none text-muted py-1">Riwayat</a>
            <a href="#tentang-kami" class="text-decoration-none text-muted py-1">Tentang Kami</a>
        </div>

        <!-- Kanan: Search, Keranjang, Akun -->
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

<!-- Hero Banner -->
<section class="hero-banner px-3">
    <div class="container" style="max-width: 680px;">
        <h1 class="font-serif fw-bold display-5 mb-2">Selamat Datang di Sweet Bakery!</h1>
        <p class="mb-4 opacity-90">Dibuat dengan bahan-bahan premium, dipanggang hangat &amp; segar setiap hari</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-gold px-4 py-2">Pesan Sekarang</a>
    </div>
</section>

<!-- Filter Kategori & Just In! -->
<section class="py-4">
    <div class="container" style="max-width: 960px;">
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
            <a href="{{ route('home') }}" class="cat-pill {{ !$kategoriSlug ? 'active' : '' }}">Semua</a>
            @foreach($kategoris as $kat)
                <a href="{{ route('home', ['kategori' => $kat->slug]) }}"
                   class="cat-pill {{ $kategoriSlug == $kat->slug ? 'active' : '' }}">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>

        <div class="just-in-banner mb-4">
            <h4 class="font-serif fw-bold mb-1">Just in!</h4>
            <p class="text-muted small mb-0">Koleksi Cookies Terbaru Kami</p>
        </div>

        <div class="row g-4">
            @forelse($produkTerbaru as $item)
                <div class="col-md-6">
                    <div class="cookie-card h-100 d-flex flex-column">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_produk }}"
                                 class="w-100" style="height: 230px; object-fit: cover;">
                            <span class="badge-new">NEW</span>
                        </div>
                        <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                            <h5 class="fw-bold mb-1">{{ $item->nama_produk }}</h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                <span class="small fw-semibold text-warning">&#9733; <span class="text-dark">4,9</span></span>
                            </div>
                            <a href="{{ route('catalog.show', $item->id_produk) }}" class="btn btn-brown w-100 py-2 mt-auto">
                                Beli Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4 small">
                    Belum ada produk cookies di kategori ini. Tambahkan produk lewat Dashboard Admin terlebih dahulu.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Kenapa Beli di Sweet Bakery? -->
<section id="tentang-kami" class="py-5">
    <div class="container" style="max-width: 820px;">
        <h4 class="font-serif fw-bold text-center mb-4">Kenapa beli di Sweet Bakery?</h4>
        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="feature-box">
                    <div class="fs-2 mb-2">🔥</div>
                    <div class="small fw-bold">Dipanggang Segar</div>
                </div>
            </div>
            <div class="col-4">
                <div class="feature-box">
                    <div class="fs-2 mb-2">📦</div>
                    <div class="small fw-bold">Kemasan Higienis</div>
                </div>
            </div>
            <div class="col-4">
                <div class="feature-box">
                    <div class="fs-2 mb-2">🚚</div>
                    <div class="small fw-bold">Pengiriman Pulau Jawa</div>
                </div>
            </div>
        </div>
        <div class="text-center">
            <a href="{{ route('catalog.index') }}" class="btn btn-gold btn-sm px-4 py-2">Pelajari Selengkapnya</a>
        </div>
    </div>
</section>

<!-- Produk Terlaris -->
<section class="bestseller-strip py-5">
    <div class="container" style="max-width: 960px;">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                <h3 class="font-serif fw-bold mb-2">Produk Terlaris</h3>
                <p class="text-muted small mb-0" style="line-height: 1.7;">
                    Produk unggulan dan terlaris bulan ini. Dibuat dengan bahan premium dan detail yang sempurna, tidak heran jika produk ini menjadi favorit banyak pelanggan. Miliki segera dan rasakan sendiri perbedaannya.
                </p>
            </div>
            <div class="col-md-7">
                <div class="row g-3">
                    @foreach($produkUnggulan->take(2) as $best)
                        <div class="col-6">
                            <a href="{{ route('catalog.show', $best->id_produk) }}" class="text-decoration-none text-dark">
                                <div class="cookie-card p-2 h-100">
                                    <img src="{{ asset('storage/' . $best->foto) }}" alt="{{ $best->nama_produk }}"
                                         class="w-100 rounded-3 mb-2" style="height: 120px; object-fit: cover;">
                                    <div class="fw-bold small text-truncate">{{ $best->nama_produk }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-1" style="font-size: 11px;">
                                        <span class="fw-bold">Rp {{ number_format($best->harga, 0, ',', '.') }}</span>
                                        <span class="text-warning">&#9733; <span class="text-muted">4,9</span></span>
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

<!-- Footer & Contact Us -->
<footer class="footer-sweet py-5">
    <div class="container" style="max-width: 960px;">
        <div class="row g-4 align-items-start">
            <div class="col-md-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-dark mb-3" style="width: 72px; height: 72px;">
                    <span class="fs-2">🍪</span>
                </div>
                <div class="small mb-2"><i class="bi bi-telephone-fill me-2"></i>(08) 480 2000</div>
                <div class="small"><i class="bi bi-envelope-fill me-2"></i>sweetbakery@email.com</div>
            </div>

            <div class="col-md-4">
                <h5 class="font-serif fw-bold mb-1">Contact Us</h5>
                <p class="small opacity-75 mb-3">Send us a message</p>
                <form onsubmit="event.preventDefault(); alert('Terima kasih, pesan Anda telah tercatat.'); this.reset();">
                    <div class="mb-2">
                        <input type="text" class="form-control form-control-sm" placeholder="Nama lengkap" required>
                    </div>
                    <div class="mb-2">
                        <input type="email" class="form-control form-control-sm" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-2">
                        <textarea class="form-control form-control-sm" rows="2" placeholder="Pesan Anda" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-gold btn-sm px-4">Submit</button>
                </form>
            </div>

            <div class="col-md-4">
                <div class="rounded-4 overflow-hidden border border-secondary" style="height: 190px;">
                    <iframe
                        src="https://www.openstreetmap.org/export/embed.html?bbox=110.35%2C-7.82%2C110.42%2C-7.77&amp;layer=mapnik"
                        style="width: 100%; height: 100%; border: 0;"
                        loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
</html>