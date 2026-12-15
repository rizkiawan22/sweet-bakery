<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - Sweet Bakery</title>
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
        .payment-box {
            background-color: var(--sb-card);
            border: 1.2px solid #D8CCB9;
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: 0 6px 18px rgba(62, 35, 22, 0.05);
        }
        .form-control, .form-select {
            background-color: var(--sb-card);
            border: 1.2px solid #D5C8B6;
            border-radius: 8px;
            font-size: 13px;
            color: var(--sb-brown);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--sb-brown);
            box-shadow: none;
        }
        .btn-gold {
            background-color: var(--sb-gold);
            color: var(--sb-brown-dark);
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 14px;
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
        .rek-highlight {
            background-color: var(--sb-soft);
            border: 1px solid var(--sb-border);
            border-radius: 10px;
            padding: 14px;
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

<!-- Konten Konfirmasi Pembayaran -->
<section class="py-5">
    <div class="container" style="max-width: 960px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="font-serif fw-bold mb-1" style="font-size: 2.25rem; color: var(--sb-brown);">
                    Konfirmasi Pembayaran
                </h1>
                <p class="text-muted small mb-0">
                    No. Pesanan: <strong style="color: var(--sb-brown);">{{ $pesanan->no_pesanan }}</strong> &bull;
                    Status: <span class="badge bg-warning text-dark">{{ $pesanan->status_pesanan }}</span>
                </p>
            </div>
            <a href="{{ route('orders.history') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                Lihat Riwayat Pesanan
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success small">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4 g-lg-5 align-items-start">
            <!-- Kiri: Informasi Tagihan & Tujuan -->
            <div class="col-lg-5">
                <div class="payment-box">
                    <h4 class="font-serif fw-bold mb-3" style="color: var(--sb-brown);">Rincian Tagihan</h4>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal Produk</span>
                        <span class="fw-semibold">Rp {{ number_format($pesanan->total_produk, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between pb-3 mb-3 small" style="border-bottom: 1px solid #C7BCA9;">
                        <span class="text-muted">Ongkir ({{ $pesanan->kurir_layanan }})</span>
                        <span class="fw-semibold">Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="font-serif fw-bold fs-5">Total Bayar</span>
                        <span class="fw-bold fs-5">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</span>
                    </div>

                    <div class="rek-highlight small">
                        <div class="fw-bold mb-1">Tujuan Pembayaran ({{ strtoupper($pesanan->metode_pembayaran) }})</div>
                        <div class="mb-1">Bank BCA: <strong>1234-567-890</strong> a.n. <strong>Sweet Bakery</strong></div>
                        <div class="mb-1">E-Wallet (GoPay/OVO/DANA): <strong>0812-3456-7890</strong></div>
                        <div class="text-muted mt-2" style="font-size: 11.5px;">
                            Alamat kirim: {{ $pesanan->alamat_pengiriman }}, {{ $pesanan->kota_kabupaten }}, {{ $pesanan->provinsi }} {{ $pesanan->kode_pos }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Form Unggah Bukti Pembayaran -->
            <div class="col-lg-7">
                <div class="payment-box">
                    <h4 class="font-serif fw-bold mb-3" style="color: var(--sb-brown);">Unggah Bukti Transfer</h4>

                    <form action="{{ route('payment.store', $pesanan->id_pesanan) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Bank / Kanal Pembayaran Pengirim</label>
                            <input type="text" name="bank_pengirim" class="form-control"
                                   placeholder="Contoh: BCA / Mandiri / GoPay / DANA"
                                   value="{{ old('bank_pengirim') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Pemilik Rekening / Akun Pengirim</label>
                            <input type="text" name="nama_pengirim" class="form-control"
                                   placeholder="Masukkan nama pengirim"
                                   value="{{ old('nama_pengirim', auth('web')->user()->nama_pelanggan ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jumlah yang Dibayarkan (Rp)</label>
                            <input type="number" name="jumlah_bayar" class="form-control"
                                   value="{{ old('jumlah_bayar', (int) $pesanan->total_bayar) }}" min="1" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Bukti Pembayaran (JPG / PNG, Maks. 2 MB)</label>
                            <input type="file" name="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png" required>
                            <div class="form-text small">Pastikan nominal transfer dan nomor referensi terlihat jelas.</div>
                        </div>

                        <button type="submit" class="btn btn-gold w-100">
                            Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>