<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Sweet Bakery</title>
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
        .cart-item-card, .summary-card {
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(62, 35, 22, 0.06);
        }
        .qty-btn-minus {
            width: 26px;
            height: 26px;
            border: none;
            border-radius: 6px;
            background-color: #EFEAE2;
            color: var(--sb-brown);
            font-weight: 700;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .qty-btn-plus {
            width: 26px;
            height: 26px;
            border: none;
            border-radius: 6px;
            background-color: var(--sb-gold);
            color: var(--sb-brown-dark);
            font-weight: 700;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-checkout-dark {
            background-color: var(--sb-brown);
            color: #FFFDF9;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 11px 16px;
            font-size: 14px;
        }
        .btn-checkout-dark:hover {
            background-color: var(--sb-brown-dark);
            color: #FFFDF9;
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
        .java-note {
            background-color: #E7E3DC;
            color: var(--sb-brown);
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
            <a href="{{ route('catalog.index') }}" class="text-decoration-none text-muted py-1">Katalog</a>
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

<!-- Konten Keranjang Belanja -->
<section class="py-5">
    <div class="container" style="max-width: 960px;">
        <h1 class="font-serif fw-bold text-center mb-5" style="font-size: 2.3rem; color: var(--sb-brown);">
            Keranjang Belanja
        </h1>

        @if(session('success'))
            <div class="alert alert-success small">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger small">{{ session('error') }}</div>
        @endif

        @if($items->isEmpty())
            <div class="cart-item-card p-5 text-center">
                <p class="text-muted mb-3">Keranjang belanja Anda masih kosong.</p>
                <a href="{{ route('catalog.index') }}" class="btn btn-brown px-4 py-2 small">Jelajahi Katalog</a>
            </div>
        @else
            <div class="row g-4 align-items-start">
                <!-- Daftar Item Keranjang -->
                <div class="col-lg-7">
                    <div class="d-flex flex-column gap-3">
                        @foreach($items as $item)
                            @php
                                $hargaSatuan = ($item->produk->harga ?? 0) + ($item->varian->tambahan_harga ?? 0);
                            @endphp
                            <div class="cart-item-card p-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset('storage/' . ($item->produk->foto ?? '')) }}"
                                         alt="{{ $item->produk->nama_produk ?? 'Cookies' }}"
                                         class="rounded-3 flex-shrink-0"
                                         style="width: 118px; height: 96px; object-fit: cover;">

                                    <div class="flex-grow-1 min-w-0">
                                        <h5 class="font-serif fw-bold mb-1 text-truncate" style="font-size: 1.15rem; color: var(--sb-brown);">
                                            {{ $item->produk->nama_produk ?? '-' }}
                                        </h5>
                                        <div class="small text-muted mb-2">
                                            Varian: {{ $item->varian->nama_varian ?? 'Standar' }}
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                            <span class="fw-bold" style="font-size: 15px; color: var(--sb-brown);">
                                                Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                            </span>

                                            <div class="d-flex align-items-center gap-2">
                                                <!-- Kurang Qty -->
                                                <form action="{{ route('cart.update', $item->id_keranjang) }}" method="POST" class="d-inline m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="action" value="decrement">
                                                    <button type="submit" class="qty-btn-minus" title="Kurangi jumlah">&minus;</button>
                                                </form>

                                                <span class="fw-bold small px-1" style="min-width: 18px; text-align: center;">
                                                    {{ $item->jumlah }}
                                                </span>

                                                <!-- Tambah Qty -->
                                                <form action="{{ route('cart.update', $item->id_keranjang) }}" method="POST" class="d-inline m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="action" value="increment">
                                                    <button type="submit" class="qty-btn-plus" title="Tambah jumlah">+</button>
                                                </form>

                                                <!-- Hapus Item -->
                                                <form action="{{ route('cart.remove', $item->id_keranjang) }}" method="POST" class="d-inline m-0 ms-1">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link p-0 text-dark" title="Hapus item">
                                                        <i class="bi bi-trash3 fs-6"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <div class="java-note">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span>Catatan: Pengiriman Khusus Jalur Darat Pulau Jawa</span>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Belanja -->
                <div class="col-lg-5">
                    <div class="summary-card p-4">
                        <h4 class="font-serif fw-bold mb-4" style="color: var(--sb-brown);">Ringkasan Belanja</h4>

                        <div class="d-flex justify-content-between align-items-center mb-3 small">
                            <span class="fw-semibold" style="color: var(--sb-brown);">Subtotal</span>
                            <span class="fw-bold" style="color: var(--sb-brown);">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-start mb-4 small">
                            <span class="fw-semibold" style="color: var(--sb-brown);">Ongkir Kirim</span>
                            <span class="text-end fw-medium" style="color: var(--sb-brown); line-height: 1.35;">
                                Ditaksir di<br>checkout
                            </span>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="btn btn-checkout-dark w-100 d-flex align-items-center justify-content-center gap-2">
                            <span>Lanjut ke Pembayaran</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

</body>
</html>