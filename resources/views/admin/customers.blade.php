@extends('layouts.admin')

@section('title', 'Daftar Pelanggan')
@section('page_title', 'Daftar Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="d-flex gap-2" style="max-width: 360px; width: 100%;">
        <input type="text" name="search" class="form-control rounded-pill px-3" placeholder="Cari nama / email pelanggan..." value="{{ $search }}">
        <button type="submit" class="btn btn-brown rounded-pill px-3"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="card-sweet p-4">
    <h5 class="font-serif fw-bold mb-3">Data Pelanggan Terdaftar</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Total Pesanan</th>
                    <th>Total Transaksi</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $plg)
                <tr>
                    <td class="fw-semibold">PLG-{{ str_pad($plg->id_pelanggan, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="fw-bold">{{ $plg->nama_pelanggan }}</td>
                    <td>{{ $plg->email }}</td>
                    <td>{{ $plg->no_hp }}</td>
                    <td>{{ $plg->pesanans_count }} Pesanan</td>
                    <td class="fw-semibold">Rp {{ number_format($plg->pesanans_sum_total_bayar ?? 0, 0, ',', '.') }}</td>
                    <td class="small text-muted">{{ $plg->created_at ? \Carbon\Carbon::parse($plg->created_at)->format('d M Y') : '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data pelanggan terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $pelanggans->links() }}
    </div>
</div>
@endsection