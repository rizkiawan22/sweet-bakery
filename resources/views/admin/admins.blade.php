@extends('layouts.admin')

@section('title', 'Kelola Akun Admin')
@section('page_title', 'Kelola Akun Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted small mb-0">Kelola hak akses pengelola toko Sweet Bakery (maksimal 5 akun).</p>
    <button type="button" class="btn btn-gold px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Admin Baru
    </button>
</div>

@if($errors->any())
    <div class="alert alert-danger small rounded-3">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card-sweet p-4">
    <h5 class="font-serif fw-bold mb-3">Daftar Administrator Terdaftar</h5>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Admin</th>
                    <th>Email Login</th>
                    <th>No. HP / WhatsApp</th>
                    <th>Status Sesi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $adm)
                <tr>
                    <td class="fw-semibold">ADM-{{ str_pad($adm->id_admin, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="fw-bold">{{ $adm->nama_admin }}</td>
                    <td>{{ $adm->email }}</td>
                    <td>{{ $adm->no_hp }}</td>
                    <td>
                        @if(auth('admin')->id() == $adm->id_admin)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">Sedang Aktif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-3 py-2">Terdaftar</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-dark me-1" data-bs-toggle="modal" data-bs-target="#modalEditAdmin{{ $adm->id_admin }}" title="Edit Admin">
                            <i class="bi bi-pencil"></i>
                        </button>

                        @if(auth('admin')->id() != $adm->id_admin)
                            <form action="{{ route('admin.admins.destroy', $adm->id_admin) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun admin {{ $adm->nama_admin }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Admin">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>

                <!-- Modal Edit Admin -->
                <div class="modal fade" id="modalEditAdmin{{ $adm->id_admin }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content rounded-4">
                            <form action="{{ route('admin.admins.update', $adm->id_admin) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title font-serif fw-bold">Edit Akun: {{ $adm->nama_admin }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Lengkap Admin</label>
                                        <input type="text" name="nama_admin" class="form-control" value="{{ $adm->nama_admin }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Email Login</label>
                                        <input type="email" name="email" class="form-control" value="{{ $adm->email }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                                        <input type="text" name="no_hp" class="form-control" value="{{ $adm->no_hp }}" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-brown">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Admin Baru -->
<div class="modal fade" id="modalTambahAdmin" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <form action="{{ route('admin.admins.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold">Tambah Akun Admin Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap Admin</label>
                        <input type="text" name="nama_admin" class="form-control" placeholder="Contoh: Admin Claritsa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Login</label>
                        <input type="email" name="email" class="form-control" placeholder="claritsa@sweetbakery.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="081234567891" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kata Sandi Keamanan</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brown">Simpan Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection