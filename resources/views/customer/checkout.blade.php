<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Sweet Bakery</title>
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
        .address-textarea {
            background-color: var(--sb-card);
            border: 1.5px solid #B6A999;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            color: var(--sb-brown);
            resize: vertical;
        }
        .address-textarea:focus {
            border-color: var(--sb-brown);
            box-shadow: none;
            background-color: var(--sb-card);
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
        .custom-radio {
            appearance: none;
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid var(--sb-brown);
            border-radius: 50%;
            display: inline-grid;
            place-content: center;
            cursor: pointer;
            background-color: var(--sb-card);
            flex-shrink: 0;
        }
        .custom-radio::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            transform: scale(0);
            transition: 0.12s ease-in-out;
            background-color: var(--sb-brown);
        }
        .custom-radio:checked::before {
            transform: scale(1);
        }
        .summary-box {
            background-color: var(--sb-card);
            border: 1.2px solid #D8CCB9;
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: 0 6px 18px rgba(62, 35, 22, 0.05);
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

<!-- Konten Checkout -->
<section class="py-5">
    <div class="container" style="max-width: 960px;">
        <h1 class="font-serif fw-bold mb-4" style="font-size: 2.35rem; color: var(--sb-brown);">
            Checkout
        </h1>

        @if(session('error'))
            <div class="alert alert-danger small">{{ session('error') }}</div>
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

        @php
            $ongkirAwal = $subtotal >= 150000 ? 0 : 20000;
            $totalAwal = $subtotal + $ongkirAwal;
            $provinsiDipilih = old('provinsi', 'DI Yogyakarta');
        @endphp

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="row g-4 g-lg-5 align-items-start">
                <!-- Kolom Kiri: Alamat, Kurir, Metode Pembayaran -->
                <div class="col-lg-7">
                    <!-- Alamat Pengiriman -->
                    <div class="mb-4">
                        <h4 class="font-serif fw-bold mb-3" style="color: var(--sb-brown);">Alamat Pengiriman</h4>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2" style="max-width: 470px;">
                            <span class="fw-bold" style="font-size: 15px;">{{ $pelanggan->nama_pelanggan }}</span>
                            <span class="fw-bold" style="font-size: 15px;">{{ $pelanggan->no_hp }}</span>
                        </div>

                        <div style="max-width: 470px;">
                            <textarea name="alamat_pengiriman" rows="3" class="form-control address-textarea mb-2"
                                      placeholder="Jl. Melati No. 12, Sleman, Yogyakarta" required>{{ old('alamat_pengiriman', $pelanggan->alamat_default ?? '') }}</textarea>

                            <div class="row g-2 mb-2">
                                <div class="col-sm-5">
                                    <select name="provinsi" id="select-provinsi" class="form-select" onchange="hitungOngkir()" required>
                                        <option value="">-- Pilih Provinsi --</option>
                                        @foreach($provinsis as $prov)
                                            <option value="{{ $prov }}" {{ $provinsiDipilih === $prov ? 'selected' : '' }}>
                                                {{ $prov }}
                                            </option>
                                        @endforeach
                                        <option value="Luar Pulau Jawa" {{ $provinsiDipilih === 'Luar Pulau Jawa' ? 'selected' : '' }}>
                                            Luar Pulau Jawa
                                        </option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <input type="text" name="kota_kabupaten" class="form-control"
                                           placeholder="Kota / Kabupaten" value="{{ old('kota_kabupaten', 'Sleman') }}" required>
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" name="kode_pos" class="form-control"
                                           placeholder="Kode Pos" value="{{ old('kode_pos', '55281') }}" required>
                                </div>
                            </div>

                            <div style="font-size: 11.5px; font-weight: 700; color: var(--sb-brown);">
                                Catatan: Pengiriman hanya khusus Pulau Jawa (Jalur Darat)
                            </div>
                        </div>
                    </div>

                    <!-- Kurir Pengiriman -->
                    <div class="mb-4">
                        <h4 class="font-serif fw-bold mb-2" style="color: var(--sb-brown);">Kurir Pengiriman</h4>
                        <label class="d-inline-flex align-items-center gap-2 cursor-pointer" style="font-size: 14px; font-weight: 700;">
                            <input type="radio" name="kurir_layanan" value="J&T Cargo Darat (2-3 Hari)" class="custom-radio"
                                   {{ old('kurir_layanan', 'J&T Cargo Darat (2-3 Hari)') === 'J&T Cargo Darat (2-3 Hari)' ? 'checked' : '' }} required>
                            <span>J&amp;T Cargo Darat (2-3 Hari)</span>
                        </label>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <h4 class="font-serif fw-bold mb-2" style="color: var(--sb-brown);">Metode Pembayaran</h4>
                        <div class="d-flex flex-column gap-2">
                            <label class="d-inline-flex align-items-center gap-2" style="font-size: 14px; font-weight: 700; cursor: pointer;">
                                <input type="radio" name="metode_pembayaran" value="transfer" class="custom-radio"
                                       {{ old('metode_pembayaran', 'transfer') === 'transfer' ? 'checked' : '' }} required>
                                <span>Transfer Bank</span>
                            </label>

                            <label class="d-inline-flex align-items-center gap-2" style="font-size: 14px; font-weight: 700; cursor: pointer;">
                                <input type="radio" name="metode_pembayaran" value="ewallet" class="custom-radio"
                                       {{ old('metode_pembayaran') === 'ewallet' ? 'checked' : '' }}>
                                <span>E-Wallet</span>
                            </label>

                            <label class="d-inline-flex align-items-center gap-2" style="font-size: 14px; font-weight: 700; cursor: pointer;">
                                <input type="radio" name="metode_pembayaran" value="cod" class="custom-radio"
                                       {{ old('metode_pembayaran') === 'cod' ? 'checked' : '' }}>
                                <span>COD</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Ringkasan Belanja & Tombol Konfirmasi -->
                <div class="col-lg-5">
                    <div class="summary-box mb-3">
                        <h4 class="font-serif fw-bold mb-3" style="color: var(--sb-brown);">Ringkasan Belanja</h4>

                        <div class="d-flex justify-content-between align-items-center mb-2 small">
                            <span class="fw-bold" style="color: var(--sb-brown);">Subtotal:</span>
                            <span class="fw-bold" style="color: var(--sb-brown);">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 small"
                             style="border-bottom: 1px solid #C7BCA9;">
                            <span class="fw-bold" style="color: var(--sb-brown);">Ongkir Kirim:</span>
                            <span id="ongkir-tampil" class="fw-bold" style="color: var(--sb-brown);">
                                Rp {{ number_format($ongkirAwal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-serif fw-bold fs-5" style="color: var(--sb-brown);">Total Bayar:</span>
                            <span id="total-tampil" class="fw-bold fs-5" style="color: var(--sb-brown);">
                                Rp {{ number_format($totalAwal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100">
                        Konfirmasi &amp; Buat Pesanan
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    const subtotalNilai = {{ (int) $subtotal }};
    const daftarJawa = ['Banten', 'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur'];

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function hitungOngkir() {
        const prov = document.getElementById('select-provinsi').value;
        let ongkir = subtotalNilai >= 150000 ? 0 : 20000;

        if (prov && !daftarJawa.includes(prov)) {
            ongkir = 0;
        }

        const total = subtotalNilai + ongkir;
        document.getElementById('ongkir-tampil').textContent = formatRupiah(ongkir);
        document.getElementById('total-tampil').textContent = formatRupiah(total);
    }

    hitungOngkir();
</script>

</body>
</html>