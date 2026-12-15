@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-sweet p-3">
            <div class="text-muted small mb-1">Total Produk Cookies</div>
            <h3 class="fw-bold mb-0">{{ $totalProduk }}</h3>
            <small class="text-success"><i class="bi bi-box-seam"></i> Katalog aktif</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-sweet p-3">
            <div class="text-muted small mb-1">Perlu Verifikasi Bayar</div>
            <h3 class="fw-bold text-warning mb-0">{{ $perluVerifikasi }}</h3>
            <small class="text-muted">Menunggu cek bukti</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-sweet p-3">
            <div class="text-muted small mb-1">Pesanan Diproses</div>
            <h3 class="fw-bold text-primary mb-0">{{ $pesananDiproses }}</h3>
            <small class="text-muted">Siap / sedang kirim</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-sweet p-3">
            <div class="text-muted small mb-1">Total Pelanggan</div>
            <h3 class="fw-bold mb-0">{{ $totalPelanggan }}</h3>
            <small class="text-muted">Akun terdaftar</small>
        </div>
    </div>
</div>

<div class="card-sweet p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="font-serif fw-bold mb-0">Pesanan Terbaru</h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-gold">Lihat Semua Pesanan</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesananTerbaru as $order)
                <tr>
                    <td class="fw-semibold">{{ $order->no_pesanan }}</td>
                    <td>{{ $order->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td class="small text-muted">{{ \Carbon\Carbon::parse($order->tanggal_pesan)->format('d M Y, H:i') }}</td>
                    <td class="fw-semibold">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                    <td class="text-uppercase small">{{ $order->metode_pembayaran }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">{{ $order->status_pesanan }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi pesanan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection