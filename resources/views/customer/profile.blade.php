<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Sweet Bakery</title>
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
            --sb-border: #E5D9C3;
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
        .profile-summary-card {
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(62, 35, 22, 0.05);
        }
        .avatar-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background-color: #22150E;
            color: #FFFDF9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            flex-shrink: 0;
        }
        .profile-name {
            font-size: 1.25rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
            color: var(--sb-brown);
        }
        .member-badge {
            background-color: #F4E6C1;
            color: #5A4016;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
            display: inline-block;
        }
        .menu-item-btn {
            width: 100%;
            background-color: var(--sb-card);
            border: 1px solid var(--sb-border);
            border-radius: 16px;
            padding: 15px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-align: left;
            color: var(--sb-brown);
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 6px 16px rgba(62, 35, 22, 0.04);
            transition: all 0.16s ease;
        }
        .menu-item-btn:hover {
            background-color: #FCF7EE;
            border-color: #C9B596;
            transform: translateX(3px);
        }
        .menu-icon-box {
            width: 44px;
            height: 40px;
            border-radius: 12px;
            background-color: #F5EBD8;
            color: #C99318;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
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

            <div class="d-flex align-items-center gap-3 text-nowrap">
                <a href="{{ route('customer.profile') }}"
                   class="text-decoration-none d-inline-flex align-items-center gap-2 small fw-bold"
                   style="color: var(--sb-brown);" title="Profil Saya">
                    <i class="bi bi-person-circle fs-4" style="color: #22150E;"></i>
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
        </div>
    </div>
</nav>

<!-- Konten Profil Saya -->
<section class="py-5">
    <div class="container" style="max-width: 960px;">
        <h1 class="font-serif fw-bold text-center mb-5" style="font-size: 2.35rem; color: var(--sb-brown);">
            Profil Saya
        </h1>

        @if(session('success'))
            <div class="alert alert-success small rounded-3">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4 align-items-start">
            <!-- Kartu Identitas Pelanggan -->
            <div class="col-lg-5">
                <div class="profile-summary-card d-flex align-items-center gap-3">
                    <div class="avatar-circle">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h3 class="font-serif fw-bold mb-1 profile-name">
                            {{ ucwords(strtolower($pelanggan->nama_pelanggan)) }}
                        </h3>
                        <div class="small mb-2 text-break" style="color: #6E584B; font-size: 13px;">
                            {{ $pelanggan->email }}
                        </div>
                        <span class="member-badge">Member Sweet Bakery</span>
                    </div>
                </div>
            </div>

            <!-- Daftar Menu Profil -->
            <div class="col-lg-7">
                <div class="d-flex flex-column gap-3">
                    <button type="button" class="menu-item-btn" data-bs-toggle="modal" data-bs-target="#modalAlamat">
                        <span class="d-flex align-items-center gap-3">
                            <span class="menu-icon-box">
                                <i class="bi bi-geo-alt-fill"></i>
                            </span>
                            <span>Alamat Pengiriman</span>
                        </span>
                        <i class="bi bi-chevron-right text-muted fs-6"></i>
                    </button>

                    <button type="button" class="menu-item-btn" data-bs-toggle="modal" data-bs-target="#modalPassword">
                        <span class="d-flex align-items-center gap-3">
                            <span class="menu-icon-box">
                                <i class="bi bi-key-fill"></i>
                            </span>
                            <span>Ubah Password</span>
                        </span>
                        <i class="bi bi-chevron-right text-muted fs-6"></i>
                    </button>

                    <button type="button" class="menu-item-btn" data-bs-toggle="modal" data-bs-target="#modalFaq">
                        <span class="d-flex align-items-center gap-3">
                            <span class="menu-icon-box">
                                <i class="bi bi-chat-square-quote-fill"></i>
                            </span>
                            <span>Bantuan &amp; FAQ</span>
                        </span>
                        <i class="bi bi-chevron-right text-muted fs-6"></i>
                    </button>

                    <form action="{{ route('customer.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="menu-item-btn">
                            <span class="d-flex align-items-center gap-3">
                                <span class="menu-icon-box">
                                    <i class="bi bi-box-arrow-right"></i>
                                </span>
                                <span>Keluar</span>
                            </span>
                            <i class="bi bi-chevron-right text-muted fs-6"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Alamat Pengiriman -->
<div class="modal fade" id="modalAlamat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0" style="background-color: var(--sb-card);">
            <form action="{{ route('customer.profile.address') }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title font-serif fw-bold">Alamat Pengiriman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor Handphone</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $pelanggan->no_hp) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat_pengiriman" rows="3" class="form-control" required>{{ old('alamat_pengiriman', $pelanggan->alamat_pengiriman ?? '') }}</textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-sm-5">
                            <label class="form-label fw-bold">Provinsi</label>
                            <select name="provinsi" class="form-select">
                                @foreach(['Banten','DKI Jakarta','Jawa Barat','Jawa Tengah','DI Yogyakarta','Jawa Timur'] as $prov)
                                    <option value="{{ $prov }}" {{ ($pelanggan->provinsi ?? '') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label fw-bold">Kota / Kab.</label>
                            <input type="text" name="kota_kabupaten" class="form-control" value="{{ old('kota_kabupaten', $pelanggan->kota_kabupaten ?? '') }}">
                        </div>
                        <div class="col-sm-3">
                            <label class="form-label fw-bold">Kode Pos</label>
                            <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $pelanggan->kode_pos ?? '') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-gold px-4">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ubah Password -->
<div class="modal fade" id="modalPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0" style="background-color: var(--sb-card);">
            <form action="{{ route('customer.profile.password') }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title font-serif fw-bold">Ubah Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kata Sandi Baru (min. 8 karakter)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-gold px-4">Perbarui Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bantuan & FAQ -->
<div class="modal fade" id="modalFaq" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0" style="background-color: var(--sb-card);">
            <div class="modal-header border-bottom">
                <h5 class="modal-title font-serif fw-bold">Bantuan &amp; FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <p class="fw-bold mb-1">1. Wilayah pengiriman cookies ke mana saja?</p>
                <p class="text-muted mb-3">Pengiriman difokuskan ke wilayah darat Pulau Jawa agar kesegaran dan kerenyahan cookies tetap terjaga.</p>

                <p class="fw-bold mb-1">2. Bagaimana cara verifikasi pembayaran transfer?</p>
                <p class="text-muted mb-3">Setelah checkout, unggah bukti transfer berformat JPG/PNG (maks. 2 MB) di halaman konfirmasi atau riwayat pesanan, lalu admin akan memverifikasinya.</p>

                <p class="fw-bold mb-1">3. Kontak layanan pelanggan?</p>
                <p class="text-muted mb-0">Telepon: (08) 480 2000 &bull; Email: sweetbakery@email.com</p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-sm btn-brown px-4" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>