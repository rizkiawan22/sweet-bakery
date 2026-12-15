<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Sweet Bakery</title>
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
        .filter-pill {
            border-radius: 999px;
            padding: 6px 20px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: 1.5px solid var(--sb-brown);
        }
        .filter-pill.active {
            background-color: var(--sb-brown);
            color: #FFFDF9;
        }
        .filter-pill:not(.active) {
            background-color: var(--sb-card);
            color: var(--sb-brown);
        }
        .history-card {
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 14px;
            padding: 18px 22px;
            box-shadow: 0 6px 18px rgba(62, 35, 22, 0.06);
        }
        .status-badge {
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            white-space: nowrap;
        }
        .status-verify {
            background-color: #D49B1A;
            color: #FFFDF9;
        }
        .status-paid {
            background-color: #2E8B46;
            color: #FFFDF9;
        }
        .status-done {
            background-color: var(--sb-brown);
            color: #FFFDF9;
        }
        .status-pending {
            background-color: #EFE5D5;
            color: var(--sb-brown);
        }
        .btn-detail-outline {
            background-color: var(--sb-card);
            color: var(--sb-brown);
            border: 1.5px solid #B9AB99;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 12.5px;
            font-weight: 700;
        }
        .btn-detail-outline:hover {
            background-color: var(--sb-soft);
            color: var(--sb-brown);
        }
        .btn-upload-dark {
            background-color: var(--sb-brown);
            color: #FFFDF9;
            border: none;
            border-radius: 8px;
            padding: 7px 16px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .btn-upload-dark:hover {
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
            <a href="{{ route('orders.history') }}" class="text-decoration-none py-1 border-bottom border-2"
               style="color: var(--sb-brown); border-color: var(--sb-gold) !important;">Riwayat</a>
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

<!-- Konten Riwayat Pesanan -->
<section class="py-5">
    <div class="container" style="max-width: 920px;">
        <h1 class="font-serif fw-bold text-center mb-4" style="font-size: 2.35rem; color: var(--sb-brown);">
            Riwayat Pesanan
        </h1>

        <!-- Filter Status -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
            <a href="{{ route('orders.history') }}" class="filter-pill {{ !$status ? 'active' : '' }}">
                Semua
            </a>
            <a href="{{ route('orders.history', ['status' => 'Diproses']) }}" class="filter-pill {{ $status === 'Diproses' ? 'active' : '' }}">
                Diproses
            </a>
            <a href="{{ route('orders.history', ['status' => 'Selesai']) }}" class="filter-pill {{ $status === 'Selesai' ? 'active' : '' }}">
                Selesai
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success small">{{ session('success') }}</div>
        @endif

        @if($pesanans->isEmpty())
            <div class="history-card p-5 text-center">
                <p class="text-muted mb-3">Belum ada riwayat pesanan pada status ini.</p>
                <a href="{{ route('catalog.index') }}" class="btn btn-brown px-4 py-2 small">Belanja Cookies</a>
            </div>
        @else
            <div class="d-flex flex-column gap-4">
                @foreach($pesanans as $order)
                    @php
                        $firstDetail = $order->details->first();
                        $produkUtama = $firstDetail->produk ?? null;
                        $varianUtama = $firstDetail->varian->nama_varian ?? null;
                        $extraCount = max(0, $order->details->count() - 1);

                        $badgeClass = 'status-pending';
                        $badgeLabel = $order->status_pesanan;

                        if ($order->status_pesanan === 'Menunggu Verifikasi') {
                            $badgeClass = 'status-verify';
                        } elseif (in_array($order->status_pesanan, ['Diproses', 'Dikirim'])) {
                            $badgeClass = 'status-paid';
                            $badgeLabel = 'Lunas / ' . $order->status_pesanan;
                        } elseif ($order->status_pesanan === 'Selesai') {
                            $badgeClass = 'status-done';
                        }
                    @endphp

                    <div class="history-card">
                        <!-- Header Nomor Pesanan & Tanggal -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold" style="font-size: 14px; color: var(--sb-brown);">
                                {{ $order->no_pesanan }}
                            </span>
                            <span class="small text-muted">
                                {{ \Carbon\Carbon::parse($order->tanggal_pesan)->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>

                        <!-- Isi Produk & Status -->
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset('storage/' . ($produkUtama->foto ?? '')) }}"
                                     alt="{{ $produkUtama->nama_produk ?? 'Cookies' }}"
                                     class="rounded-3 flex-shrink-0"
                                     style="width: 118px; height: 84px; object-fit: cover;">

                                <div>
                                    <div class="fw-bold mb-2" style="font-size: 15px; color: var(--sb-brown);">
                                        {{ $produkUtama->nama_produk ?? 'Pesanan Sweet Bakery' }}
                                        @if($varianUtama)
                                            <span class="fw-semibold">({{ $varianUtama }})</span>
                                        @endif
                                        @if($extraCount > 0)
                                            <span class="small text-muted fw-normal">+{{ $extraCount }} item lainnya</span>
                                        @endif
                                    </div>

                                    <div style="font-size: 14.5px; color: var(--sb-brown);">
                                        Total: <strong>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-column align-items-md-end gap-2">
                                <span class="status-badge {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>

                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn-detail-outline"
                                            data-bs-toggle="modal" data-bs-target="#detailModal{{ $order->id_pesanan }}">
                                        Detail Pesanan
                                    </button>

                                    @if($order->metode_pembayaran !== 'cod')
                                        <a href="{{ route('payment.create', $order->id_pesanan) }}" class="btn-upload-dark">
                                            Upload Bukti
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detail Pesanan & Cetak Struk -->
                    <div class="modal fade" id="detailModal{{ $order->id_pesanan }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0" style="background-color: var(--sb-card);">
                                <div class="modal-header border-bottom">
                                    <h5 class="modal-title font-serif fw-bold">Detail {{ $order->no_pesanan }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body small">
                                    <div class="mb-2"><strong>Status:</strong> {{ $order->status_pesanan }}</div>
                                    <div class="mb-2"><strong>Metode Pembayaran:</strong> {{ strtoupper($order->metode_pembayaran) }}</div>
                                    <div class="mb-3">
                                        <strong>Alamat Pengiriman:</strong><br>
                                        {{ $order->alamat_pengiriman }}, {{ $order->kota_kabupaten }}, {{ $order->provinsi }} {{ $order->kode_pos }}
                                    </div>

                                    <div class="border-top pt-2 mb-2 fw-bold">Rincian Item:</div>
                                    @foreach($order->details as $detail)
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>
                                                {{ $detail->produk->nama_produk ?? '-' }}
                                                @if($detail->varian) ({{ $detail->varian->nama_varian }}) @endif
                                                &times; {{ $detail->jumlah }}
                                            </span>
                                            <span class="fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach

                                    <hr>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Subtotal Produk</span>
                                        <span>Rp {{ number_format($order->total_produk, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Ongkos Kirim</span>
                                        <span>Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold fs-6">
                                        <span>Total Bayar</span>
                                        <span>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <div class="modal-footer border-top">
                                    <a href="{{ route('orders.invoice', $order->id_pesanan) }}" target="_blank"
                                       class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        <i class="bi bi-printer me-1"></i> Cetak Struk
                                    </a>
                                    <button type="button" class="btn btn-sm btn-brown px-3" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>