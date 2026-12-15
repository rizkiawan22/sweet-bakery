@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page_title', 'Manajemen Pesanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex gap-2" style="max-width: 340px; width: 100%;">
        <input type="text" name="search" class="form-control rounded-pill px-3" placeholder="Cari no. pesanan / nama..." value="{{ $search }}">
        <button type="submit" class="btn btn-brown rounded-pill px-3"><i class="bi bi-search"></i></button>
    </form>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm rounded-pill px-3 {{ !$status ? 'btn-brown' : 'btn-outline-secondary' }}">Semua</a>
        <a href="{{ route('admin.orders.index', ['status' => 'Menunggu Verifikasi']) }}" class="btn btn-sm rounded-pill px-3 {{ $status == 'Menunggu Verifikasi' ? 'btn-brown' : 'btn-outline-secondary' }}">Menunggu Verifikasi</a>
        <a href="{{ route('admin.orders.index', ['status' => 'Diproses']) }}" class="btn btn-sm rounded-pill px-3 {{ $status == 'Diproses' ? 'btn-brown' : 'btn-outline-secondary' }}">Diproses</a>
        <a href="{{ route('admin.orders.index', ['status' => 'Selesai']) }}" class="btn btn-sm rounded-pill px-3 {{ $status == 'Selesai' ? 'btn-brown' : 'btn-outline-secondary' }}">Selesai</a>
    </div>
</div>

<div class="card-sweet p-4">
    <h5 class="font-serif fw-bold mb-3">Daftar Pesanan & Verifikasi</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                    <th>Metode</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanans as $order)
                <tr>
                    <td class="fw-bold">{{ $order->no_pesanan }}</td>
                    <td>{{ $order->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td class="small text-muted">{{ \Carbon\Carbon::parse($order->tanggal_pesan)->format('d M, H:i') }}</td>
                    <td class="fw-semibold">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                    <td class="text-uppercase small">{{ $order->metode_pembayaran }}</td>
                    <td>
                        @if($order->pembayaran)
                            <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold"
                                    data-bs-toggle="modal" data-bs-target="#modalVerif{{ $order->id_pesanan }}">
                                Lihat Bukti
                            </button>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $badgeClass = match($order->status_pesanan) {
                                'Menunggu Verifikasi' => 'bg-warning text-dark',
                                'Diproses'            => 'bg-primary',
                                'Dikirim'             => 'bg-info text-dark',
                                'Selesai'             => 'bg-success',
                                'Dibatalkan'          => 'bg-danger',
                                default               => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">{{ $order->status_pesanan }}</span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex flex-column gap-1 align-items-center">
                            @if($order->pembayaran && $order->pembayaran->status_verifikasi === 'Menunggu')
                                <button type="button" class="btn btn-sm btn-gold w-100" data-bs-toggle="modal" data-bs-target="#modalVerif{{ $order->id_pesanan }}">
                                    Verifikasi
                                </button>
                            @endif

                            <form action="{{ route('admin.orders.status', $order->id_pesanan) }}" method="POST" class="w-100">
                                @csrf
                                @method('PATCH')
                                <select name="status_pesanan" class="form-select form-select-sm" onchange="this.form.submit()">
                                    @foreach(['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $st)
                                        <option value="{{ $st }}" {{ $order->status_pesanan == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>

                            <a href="{{ route('admin.orders.invoice', $order->id_pesanan) }}" target="_blank" class="btn btn-sm btn-outline-dark w-100">
                                <i class="bi bi-printer me-1"></i> Invoice
                            </a>
                        </div>
                    </td>
                </tr>

                <!-- Modal Verifikasi Bukti Transfer -->
                @if($order->pembayaran)
                <div class="modal fade" id="modalVerif{{ $order->id_pesanan }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content rounded-4">
                            <form action="{{ route('admin.orders.verify', $order->id_pesanan) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="modal-header">
                                    <h5 class="modal-title font-serif fw-bold">Verifikasi Pembayaran ({{ $order->no_pesanan }})</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3 small bg-light p-3 rounded-3">
                                        <div><strong>Bank / E-Wallet:</strong> {{ $order->pembayaran->bank_pengirim }}</div>
                                        <div><strong>Nama Pengirim:</strong> {{ $order->pembayaran->nama_pengirim }}</div>
                                        <div><strong>Nominal Transfer:</strong> Rp {{ number_format($order->pembayaran->jumlah_bayar, 0, ',', '.') }}</div>
                                        <div><strong>Tagihan Pesanan:</strong> Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</div>
                                    </div>

                                    <div class="text-center mb-3">
                                        <img src="{{ asset('storage/' . $order->pembayaran->bukti_bayar) }}" alt="Bukti Transfer"
                                             class="img-fluid rounded-3 border" style="max-height: 260px;">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Keputusan Verifikasi</label>
                                        <select name="status_verifikasi" class="form-select" required>
                                            <option value="Valid">Valid (Setujui & Kurangi Stok)</option>
                                            <option value="Ditolak">Ditolak (Minta Unggah Ulang)</option>
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Catatan Admin (Wajib jika ditolak)</label>
                                        <input type="text" name="catatan_admin" class="form-control" placeholder="Contoh: Nominal transfer sesuai / Bukti buram" value="{{ $order->pembayaran->catatan_admin }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-brown">Simpan Verifikasi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada data transaksi pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $pesanans->links() }}
    </div>
</div>
@endsection