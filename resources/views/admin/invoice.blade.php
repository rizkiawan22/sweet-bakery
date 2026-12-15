<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $pesanan->no_pesanan }} - Sweet Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FAF6F0;
            color: #3E2316;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-serif { font-family: 'Playfair Display', serif; }
        .invoice-box {
            max-width: 780px;
            margin: 32px auto;
            background: #FFFDF9;
            padding: 36px 40px;
            border-radius: 18px;
            border: 1px solid #E5D9C3;
            box-shadow: 0 10px 28px rgba(62, 35, 22, 0.06);
        }
        .table thead th {
            background-color: #F3ECE0;
            color: #3E2316;
            border-color: #E5D9C3;
        }
        .table td, .table th {
            border-color: #E5D9C3;
        }
        .btn-gold {
            background-color: #D9A426;
            color: #28150C;
            font-weight: 700;
            border: none;
            border-radius: 8px;
        }
        .btn-gold:hover {
            background-color: #C2901C;
            color: #28150C;
        }
        @media print {
            body {
                background: #FFF;
                color: #000;
            }
            .no-print {
                display: none !important;
            }
            .invoice-box {
                border: none;
                box-shadow: none;
                max-width: 100%;
                margin: 0;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
<div class="invoice-box">
    <!-- Kop Invoice -->
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 mb-4" style="border-bottom: 1.5px solid #E5D9C3;">
        <div>
            <img src="{{ asset('images/logo-sweet-bakery.png') }}" alt="Sweet Bakery"
                 style="height: 46px; width: auto; object-fit: contain;" class="mb-2">
            <p class="text-muted small mb-0">Pengiriman Khusus Jalur Darat Pulau Jawa</p>
        </div>
        <div class="text-md-end">
            <h5 class="font-serif fw-bold mb-1" style="color: #3E2316;">INVOICE</h5>
            <div class="small fw-bold">{{ $pesanan->no_pesanan }}</div>
            <div class="small text-muted">
                {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->translatedFormat('d M Y, H:i') }} WIB
            </div>
        </div>
    </div>

    <!-- Informasi Penerima & Pengiriman -->
    <div class="row g-3 mb-4 small">
        <div class="col-sm-6">
            <div class="text-muted fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">DITAGIHKAN KEPADA:</div>
            <div class="fw-bold fs-6 mb-1">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</div>
            <div class="mb-1">{{ $pesanan->pelanggan->no_hp ?? '-' }}</div>
            <div class="text-muted">
                {{ $pesanan->alamat_pengiriman }}, {{ $pesanan->kota_kabupaten }}, {{ $pesanan->provinsi }} {{ $pesanan->kode_pos }}
            </div>
        </div>
        <div class="col-sm-6 text-sm-end">
            <div class="text-muted fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">DETAIL PENGIRIMAN &amp; BAYAR:</div>
            <div class="mb-1">Kurir: <strong>{{ $pesanan->kurir_layanan }}</strong></div>
            <div class="mb-1">Metode: <strong class="text-uppercase">{{ $pesanan->metode_pembayaran }}</strong></div>
            <div>
                Status Pesanan:
                <span class="badge rounded-pill px-3 py-1" style="background-color: #3E2316; color: #FFFDF9;">
                    {{ $pesanan->status_pesanan }}
                </span>
            </div>
        </div>
    </div>

    <!-- Rincian Item Pesanan -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle small mb-0">
            <thead>
                <tr>
                    <th style="width: 48px;">No</th>
                    <th>Produk &amp; Varian</th>
                    <th class="text-center" style="width: 70px;">Qty</th>
                    <th class="text-end" style="width: 135px;">Harga Satuan</th>
                    <th class="text-end" style="width: 145px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanan->details as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>
                            <span class="fw-semibold">{{ $item->produk->nama_produk ?? '-' }}</span>
                            @if($item->varian)
                                <span class="text-muted">({{ $item->varian->nama_varian }})</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Ringkasan Pembayaran -->
    <div class="row justify-content-end small">
        <div class="col-md-6 col-lg-5">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Subtotal Produk:</span>
                <span class="fw-semibold">Rp {{ number_format($pesanan->total_produk, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between pb-2 mb-2" style="border-bottom: 1px solid #E5D9C3;">
                <span class="text-muted">Ongkos Kirim:</span>
                <span class="fw-semibold">Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center fw-bold fs-6 pt-1">
                <span>Total Bayar:</span>
                <span>Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi (Tersembunyi Saat Dicetak) -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4 pt-3 no-print" style="border-top: 1px solid #E5D9C3;">
        <button type="button" onclick="window.history.back()" class="btn btn-outline-secondary px-4" style="border-radius: 8px;">
            &larr; Kembali
        </button>
        <button type="button" onclick="window.print()" class="btn btn-gold px-4">
            &#128424; Cetak Struk / Simpan PDF
        </button>
    </div>
</div>
</body>
</html>